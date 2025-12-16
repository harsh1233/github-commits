<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CommitApiTest extends TestCase
{

    public function test_commits_endpoint_returns_weekly_grouped_json()
    {
        $response = $this->get('/laravel/laravel');

        $response->assertStatus(200)
            ->assertJsonStructure([
                [
                    'week',
                    'count',
                    'commits'
                ]
            ]);
    }


    public function test_commits_endpoint_accepts_since_and_until_parameters()
    {
        $response = $this->get(
            '/laravel/laravel?since=2024-01-01&until=2024-02-01'
        );

        $response->assertStatus(200)
            ->assertJsonIsArray();
    }


    public function test_invalid_repository_returns_error()
    {
        $response = $this->get('/invalid-user/invalid-repo');

        $response->assertStatus(500)
            ->assertJson([
                'error' => 'Unable to fetch commits from GitHub'
            ]);
    }
}
