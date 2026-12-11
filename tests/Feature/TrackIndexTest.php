<?php

use App\Models\Track;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('renders the tracks page with visible tracks', function () {
    Track::create([
        'uuid' => 'test-track',
        'title' => 'Test Song',
        'artist' => 'Test Artist',
        'music' => 'test-song.mp3',
        'display' => true,
    ]);

    $response = $this->get('/tracks');

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('Tracks/Index')
        ->has('tracks', 1)
        ->where('tracks.0.title', 'Test Song')
        ->where('tracks.0.artist', 'Test Artist')
    );
});
