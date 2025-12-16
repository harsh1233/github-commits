<?php

namespace App\Http\Controllers;

use App\Services\GitHubCommitService;
use Carbon\Carbon;

use Illuminate\Http\Request;

class CommitController extends Controller
{
    public function index(
        Request $request,
        string $user,
        string $repository,
        GitHubCommitService $service
    ) {
        $since = $request->query(
            'since',
            Carbon::now()->subWeeks(4)->toISOString()
        );

        $until = $request->query(
            'until',
            Carbon::now()->toISOString()
        );

        try {
            $commits = $service->fetchCommits(
                $user,
                $repository,
                $since,
                $until
            );
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Unable to fetch commits from GitHub'
            ], 500);
        }

        $groupedByWeek = [];

        foreach ($commits as $commit) {
            $commitDate = Carbon::parse(
                $commit['commit']['author']['date']
            );

            $weekNumber = $commitDate->weekOfYear;

            if (!isset($groupedByWeek[$weekNumber])) {
                $groupedByWeek[$weekNumber] = [
                    'week' => $weekNumber,
                    'count' => 0,
                    'commits' => [],
                ];
            }

            $groupedByWeek[$weekNumber]['commits'][] = $commit;
            $groupedByWeek[$weekNumber]['count']++;
        }

        return response()->json(
            array_values($groupedByWeek)
        );
    }
}
