<?php

use App\Models\ApiKey;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;

test('users can create an api key', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('api-keys.store'), [
        'name' => 'Ma clé',
    ]);

    $response->assertRedirect(route('api-keys.index'));

    $plainKey = session('newApiKey');

    expect($plainKey)->toHaveLength(60);
    $this->assertDatabaseHas('api_keys', [
        'user_id' => $user->id,
        'name' => 'Ma clé',
        'key' => hash('sha256', $plainKey),
    ]);
});

test('users can update their own api key', function () {
    $user = User::factory()->create();
    $apiKey = ApiKey::create([
        'uuid' => 'key-test',
        'user_id' => $user->id,
        'name' => 'Ancien nom',
        'key' => hash('sha256', 'secret'),
    ]);

    $response = $this->actingAs($user)->put(route('api-keys.update', $apiKey), [
        'name' => 'Nouveau nom',
    ]);

    $response->assertRedirect(route('api-keys.index'));
    expect($apiKey->fresh()->name)->toBe('Nouveau nom');
});

test('users cannot edit another users api key', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $apiKey = ApiKey::create([
        'uuid' => 'key-test',
        'user_id' => $other->id,
        'name' => 'Clé privée',
        'key' => hash('sha256', 'secret'),
    ]);

    $this->actingAs($user)->get(route('api-keys.edit', $apiKey))->assertForbidden();
});

test('users can delete their own api key', function () {
    $user = User::factory()->create();
    $apiKey = ApiKey::create([
        'uuid' => 'key-test',
        'user_id' => $user->id,
        'name' => 'À supprimer',
        'key' => hash('sha256', 'secret'),
    ]);

    $this->actingAs($user)->delete(route('api-keys.destroy', $apiKey));

    expect(ApiKey::find($apiKey->id))->toBeNull();
});

test('the playlists api route requires a valid api key', function () {
    $this->getJson('/api/playlists')->assertUnauthorized();
    $this->withHeader('x-api-key', 'invalid')->getJson('/api/playlists')->assertUnauthorized();
});

test('the playlists api route returns the users playlists with tracks', function () {
    $user = User::factory()->create();
    $playlist = Playlist::create([
        'uuid' => 'ply-test',
        'user_id' => $user->id,
        'title' => 'Mes musiques',
    ]);
    $track = Track::factory()->create();
    $playlist->tracks()->attach($track->id);

    ApiKey::create([
        'uuid' => 'key-test',
        'user_id' => $user->id,
        'name' => 'Test',
        'key' => hash('sha256', 'secret'),
    ]);

    $response = $this->withHeader('x-api-key', 'secret')->getJson('/api/playlists');

    $response->assertOk()
        ->assertJsonPath('0.title', 'Mes musiques')
        ->assertJsonPath('0.tracks.0.title', $track->title);
});

test('users can open the api key tester', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('api-keys.test'))->assertOk();
});
