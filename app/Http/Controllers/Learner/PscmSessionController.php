<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PscmSession;
use App\Models\PscmUserAttempt;

class PscmSessionController extends Controller
{
    /**
     * Resolve the session where the student left off.
     * Hierarchy:
     * 1. If authenticated: next session after latest completed attempt.
     * 2. Cached active session for authenticated user.
     * 3. Session / Cookie stored active session.
     * 4. Fallback: First published session ever created.
     */
    public static function getContinueSession(?Request $request = null): ?PscmSession
    {
        $request = $request ?? request();

        // 1. If authenticated, check latest completed attempt
        if (auth()->check()) {
            $latestAttempt = PscmUserAttempt::where('user_id', auth()->id())
                ->whereNotNull('completed_at')
                ->latest('completed_at')
                ->first();

            if ($latestAttempt && $latestAttempt->session && $latestAttempt->session->status === 'published') {
                $completed = $latestAttempt->session;

                // Find the next published session created chronologically after the completed one
                $next = PscmSession::where('status', 'published')
                    ->where(function ($q) use ($completed) {
                        $q->where('created_at', '>', $completed->created_at)
                          ->orWhere(function ($q2) use ($completed) {
                              $q2->where('created_at', '=', $completed->created_at)
                                 ->where('id', '>', $completed->id);
                          });
                    })
                    ->orderBy('created_at', 'asc')
                    ->orderBy('id', 'asc')
                    ->first();

                if ($next) {
                    return $next;
                }

                // If student completed all sessions, return the last completed session
                return $completed;
            }

            // Check cached active session for user
            $cachedId = cache()->get('pscm_last_session_user_' . auth()->id());
            if ($cachedId) {
                $sess = PscmSession::where('id', $cachedId)->where('status', 'published')->first();
                if ($sess) {
                    return $sess;
                }
            }
        }

        // 2. Check Laravel session
        $sessId = session('pscm_last_session_id');
        if ($sessId) {
            $sess = PscmSession::where('id', $sessId)->where('status', 'published')->first();
            if ($sess) {
                return $sess;
            }
        }

        $sessSlug = session('pscm_last_session_slug');
        if ($sessSlug) {
            $sess = PscmSession::where('slug', $sessSlug)->where('status', 'published')->first();
            if ($sess) {
                return $sess;
            }
        }

        // 3. Check Cookie
        $cookieSlug = $request ? $request->cookie('pscm_last_slug') : null;
        if ($cookieSlug) {
            $sess = PscmSession::where('slug', $cookieSlug)->where('status', 'published')->first();
            if ($sess) {
                return $sess;
            }
        }

        // 4. Default: First session created (chronological origin)
        return PscmSession::where('status', 'published')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->first();
    }

    /**
     * Calculate 1-indexed sequential unit position of a session across the curriculum.
     */
    public static function getSessionUnitNumber(PscmSession $session, ?string $category = null): int
    {
        $query = PscmSession::where('status', 'published');
        if ($category) {
            $query->where('category', $category);
        }

        return $query->where(function ($q) use ($session) {
                $q->where('created_at', '<', $session->created_at)
                  ->orWhere(function ($q2) use ($session) {
                      $q2->where('created_at', '=', $session->created_at)
                         ->where('id', '<=', $session->id);
                  });
            })
            ->count();
    }

    /**
     * Direct endpoint to resume practice where the student left off.
     */
    public function continueSession(Request $request)
    {
        $session = self::getContinueSession($request);

        if (!$session) {
            return redirect()->route('learner.pscm.index')
                ->with('info', 'No published course units available yet.');
        }

        return redirect()->route('learner.pscm.show', $session->slug);
    }

    /**
     * Launch directly into Unit 1 of a specific category in the Reels player.
     */
    public function categoryStart(Request $request, string $category)
    {
        $validCategories = array_keys(PscmSession::CATEGORIES);
        if (!in_array($category, $validCategories, true)) {
            return redirect()->route('learner.pscm.index');
        }

        $firstSession = PscmSession::where('status', 'published')
            ->where('category', $category)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        if (!$firstSession) {
            return redirect()->route('learner.pscm.index')
                ->with('info', "No units published in {$category} yet.");
        }

        return redirect()->route('learner.pscm.show', [
            'slug' => $firstSession->slug,
            'category' => $category,
        ]);
    }

    public function index(Request $request)
    {
        $categories = PscmSession::CATEGORIES;

        // If a category query param is passed (e.g. from legacy links), jump straight into that category's Reels
        $requestedCategory = $request->get('category');
        if ($requestedCategory && array_key_exists($requestedCategory, $categories)) {
            return $this->categoryStart($request, $requestedCategory);
        }

        $categoryCounts = PscmSession::where('status', 'published')
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $continueSession = self::getContinueSession($request);
        $continueUnitNumber = $continueSession ? self::getSessionUnitNumber($continueSession) : 1;
        $totalUnits = (int) $categoryCounts->sum();

        $hasProgressed = $continueUnitNumber > 1
            || (bool) session('pscm_last_session_slug')
            || (bool) $request->cookie('pscm_last_slug')
            || (auth()->check() && PscmUserAttempt::where('user_id', auth()->id())->whereNotNull('completed_at')->exists());

        return view('learner.pscm_sessions.index', compact(
            'categories',
            'categoryCounts',
            'continueSession',
            'continueUnitNumber',
            'totalUnits',
            'hasProgressed'
        ));
    }

    public function show(Request $request, $slug)
    {
        $session = PscmSession::where('slug', $slug)->where('status', 'published')->firstOrFail();

        $activeCategoryFilter = $request->query('category');
        if ($activeCategoryFilter && !array_key_exists($activeCategoryFilter, PscmSession::CATEGORIES)) {
            $activeCategoryFilter = null;
        }

        // Find previous and next sessions chronologically (scoped to category if activeCategoryFilter is set)
        $nextQuery = PscmSession::where('status', 'published');
        if ($activeCategoryFilter) {
            $nextQuery->where('category', $activeCategoryFilter);
        }
        $nextSession = $nextQuery
            ->where(function ($q) use ($session) {
                $q->where('created_at', '>', $session->created_at)
                  ->orWhere(function ($q2) use ($session) {
                      $q2->where('created_at', '=', $session->created_at)
                         ->where('id', '>', $session->id);
                  });
            })
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        $prevQuery = PscmSession::where('status', 'published');
        if ($activeCategoryFilter) {
            $prevQuery->where('category', $activeCategoryFilter);
        }
        $prevSession = $prevQuery
            ->where(function ($q) use ($session) {
                $q->where('created_at', '<', $session->created_at)
                  ->orWhere(function ($q2) use ($session) {
                      $q2->where('created_at', '=', $session->created_at)
                         ->where('id', '<', $session->id);
                  });
            })
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        // Calculate unit numbering (scoped to category if filtering, else global)
        $unitNumber = self::getSessionUnitNumber($session, $activeCategoryFilter);
        $totalQuery = PscmSession::where('status', 'published');
        if ($activeCategoryFilter) {
            $totalQuery->where('category', $activeCategoryFilter);
        }
        $totalUnits = $totalQuery->count();

        // Record student's current active session
        session([
            'pscm_last_session_id' => $session->id,
            'pscm_last_session_slug' => $session->slug,
        ]);
        if (auth()->check()) {
            cache()->put('pscm_last_session_user_' . auth()->id(), $session->id, now()->addDays(90));
        }
        cookie()->queue('pscm_last_slug', $session->slug, 60 * 24 * 90);

        // 3-Tier Access Gating Check:
        $formattedCurrent = self::formatSessionForFeed($session, $unitNumber, $totalUnits, auth()->user());
        $isLocked = $formattedCurrent['is_locked'];
        $lockReason = $formattedCurrent['lock_reason'];

        // Preload immediate next session so the first swipe between units is instant
        $initialFeedSessions = [$formattedCurrent];
        if ($nextSession) {
            $initialFeedSessions[] = self::formatSessionForFeed($nextSession, $unitNumber + 1, $totalUnits, auth()->user());
        }

        $hasPrevSession = (bool) $prevSession;
        $hasNextSession = (bool) $nextSession;

        return view('learner.pscm_sessions.show', compact(
            'session',
            'prevSession',
            'nextSession',
            'unitNumber',
            'totalUnits',
            'isLocked',
            'lockReason',
            'initialFeedSessions',
            'hasPrevSession',
            'hasNextSession',
            'activeCategoryFilter'
        ));
    }

    /**
     * Format a PscmSession for the vertical swipe feed with 3-tier access gating.
     */
    public static function formatSessionForFeed(PscmSession $session, int $unitNumber, int $totalUnits, $user = null): array
    {
        $isAdmin = $user && $user->isAdmin();
        $isSubscribed = $user && $user->isSubscribed();

        $accessLevel = $session->access_level ?? 'premium';
        $isLocked = false;
        $lockReason = null;

        if ($accessLevel === 'premium') {
            if (!$isAdmin && !$isSubscribed) {
                $isLocked = true;
                $lockReason = 'requires_premium';
            }
        } elseif ($accessLevel === 'registered') {
            if (!$user) {
                $isLocked = true;
                $lockReason = 'requires_registration';
            }
        }

        $base = [
            'id' => $session->id,
            'slug' => $session->slug,
            'title' => $session->title,
            'category' => $session->category ?? 'GK',
            'unit_number' => $unitNumber,
            'total_units' => $totalUnits,
            'access_level' => $accessLevel,
            'is_locked' => $isLocked,
            'lock_reason' => $lockReason,
        ];

        if ($isLocked) {
            return $base;
        }

        return array_merge($base, [
            'hook_question' => $session->hook_question,
            'media' => $session->media,
            'lesson_content' => $session->lesson_content,
            'practice_mcqs' => $session->practice_mcqs ?? [],
            'omr_config' => $session->omr_config ?? [],
        ]);
    }

    /**
     * Lazy-load adjacent sessions (next or prev) for the Instagram-style vertical feed.
     */
    public function adjacentFeed(Request $request)
    {
        $slug = $request->query('slug');
        $direction = $request->query('direction', 'next');
        $limit = max(1, min(5, (int) $request->query('limit', 2)));
        $category = $request->query('category');
        if ($category && !array_key_exists($category, PscmSession::CATEGORIES)) {
            $category = null;
        }

        $anchor = PscmSession::where('slug', $slug)->where('status', 'published')->first();
        if (!$anchor) {
            return response()->json(['sessions' => [], 'has_more' => false], 404);
        }

        $totalQuery = PscmSession::where('status', 'published');
        if ($category) {
            $totalQuery->where('category', $category);
        }
        $totalUnits = $totalQuery->count();
        $anchorUnitNumber = self::getSessionUnitNumber($anchor, $category);
        $user = auth()->user();

        if ($direction === 'prev') {
            $qPrev = PscmSession::where('status', 'published');
            if ($category) {
                $qPrev->where('category', $category);
            }
            $rows = $qPrev
                ->where(function ($q) use ($anchor) {
                    $q->where('created_at', '<', $anchor->created_at)
                      ->orWhere(function ($q2) use ($anchor) {
                          $q2->where('created_at', '=', $anchor->created_at)
                             ->where('id', '<', $anchor->id);
                      });
                })
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->limit($limit + 1)
                ->get();

            $hasMore = $rows->count() > $limit;
            $slice = $rows->take($limit)->values();

            // Return in chronological order (oldest -> newest) so prepending preserves order
            $formatted = [];
            foreach ($slice as $offset => $sess) {
                $unitNum = max(1, $anchorUnitNumber - ($offset + 1));
                $formatted[] = self::formatSessionForFeed($sess, $unitNum, $totalUnits, $user);
            }
            $formatted = array_reverse($formatted);

            return response()->json([
                'sessions' => $formatted,
                'has_more' => $hasMore,
            ]);
        }

        $qNext = PscmSession::where('status', 'published');
        if ($category) {
            $qNext->where('category', $category);
        }
        $rows = $qNext
            ->where(function ($q) use ($anchor) {
                $q->where('created_at', '>', $anchor->created_at)
                  ->orWhere(function ($q2) use ($anchor) {
                      $q2->where('created_at', '=', $anchor->created_at)
                         ->where('id', '>', $anchor->id);
                  });
            })
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->limit($limit + 1)
            ->get();

        $hasMore = $rows->count() > $limit;
        $slice = $rows->take($limit)->values();

        $formatted = [];
        foreach ($slice as $offset => $sess) {
            $unitNum = $anchorUnitNumber + $offset + 1;
            $formatted[] = self::formatSessionForFeed($sess, $unitNum, $totalUnits, $user);
        }

        return response()->json([
            'sessions' => $formatted,
            'has_more' => $hasMore,
        ]);
    }

    /**
     * Lightweight endpoint to sync the student's active session when swiping in the feed.
     */
    public function trackActive(Request $request)
    {
        $slug = $request->input('slug');
        if (!$slug) {
            return response()->json(['ok' => false], 400);
        }

        $session = PscmSession::where('slug', $slug)->where('status', 'published')->first();
        if (!$session) {
            return response()->json(['ok' => false], 404);
        }

        session([
            'pscm_last_session_id' => $session->id,
            'pscm_last_session_slug' => $session->slug,
        ]);
        if (auth()->check()) {
            cache()->put('pscm_last_session_user_' . auth()->id(), $session->id, now()->addDays(90));
        }
        cookie()->queue('pscm_last_slug', $session->slug, 60 * 24 * 90);

        return response()->json(['ok' => true]);
    }

    public function storeAttempt(Request $request, $sessionId)
    {
        $session = PscmSession::findOrFail($sessionId);

        $userId = auth()->id();
        if (!$userId) {
            $fallbackUser = \App\Models\User::first();
            $userId = $fallbackUser ? $fallbackUser->id : null;
        }

        $attempt = null;
        if ($userId) {
            $attempt = PscmUserAttempt::create([
                'user_id' => $userId,
                'session_id' => $session->id,
                'practice_responses' => $request->input('practice_responses', []),
                'omr_responses' => $request->input('omr_responses', []),
                'gamification' => $request->input('gamification', []),
                'completed_at' => now(),
            ]);
        }

        // Record completed session
        session([
            'pscm_last_completed_id' => $session->id,
            'pscm_last_completed_slug' => $session->slug,
        ]);
        if (auth()->check()) {
            cache()->put('pscm_latest_completed_user_' . auth()->id(), $session->id, now()->addDays(90));
        }

        // Automatically point next resume target to the next unit
        $nextSession = PscmSession::where('status', 'published')
            ->where(function ($q) use ($session) {
                $q->where('created_at', '>', $session->created_at)
                  ->orWhere(function ($q2) use ($session) {
                      $q2->where('created_at', '=', $session->created_at)
                         ->where('id', '>', $session->id);
                  });
            })
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        if ($nextSession) {
            session([
                'pscm_last_session_id' => $nextSession->id,
                'pscm_last_session_slug' => $nextSession->slug,
            ]);
            if (auth()->check()) {
                cache()->put('pscm_last_session_user_' . auth()->id(), $nextSession->id, now()->addDays(90));
            }
            cookie()->queue('pscm_last_slug', $nextSession->slug, 60 * 24 * 90);
        }

        return response()->json([
            'success' => true,
            'attempt_id' => $attempt?->id,
            'next_slug' => $nextSession?->slug,
        ]);
    }
}
