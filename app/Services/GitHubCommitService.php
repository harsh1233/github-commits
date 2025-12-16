<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GitHubCommitService
{
    public function fetchCommits(
        string $user,
        string $repo,
        string $since,
        string $until
    ): array {
        $response = Http::withHeaders([
            'Accept' => 'application/vnd.github+json',
        ])->get(
            "https://api.github.com/repos/{$user}/{$repo}/commits",
            [
                'since' => $since,
                'until' => $until,
                'per_page' => 100,
            ]
        );

        if ($response->failed()) {
            throw new \Exception('Failed to fetch commits from GitHub API');
        }

        return $response->json();
    }
}
