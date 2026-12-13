<?php

use App\Models\Track;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

test('admins can create a track', function () {
    $admin = User::factory()->create(['admin' => true]);

    $response = $this->actingAs($admin)->post(route('tracks.store'), [
        'title' => 'Nouvelle musique',
        'artist' => 'Artiste',
        'image' => UploadedFile::fake()->image('cover.jpg'),
        'music' => UploadedFile::fake()->create('song.mp3', 500, 'audio/mpeg'),
    ]);

    $response->assertRedirect(route('tracks.index'));
    $response->assertSessionHas('success', 'La musique a été créée.');

    expect(Track::where('title', 'Nouvelle musique')->exists())->toBeTrue();
});

test('non admin users cannot create a track', function () {
    $user = User::factory()->create(['admin' => false]);

    $response = $this->actingAs($user)->post(route('tracks.store'), [
        'title' => 'Nouvelle musique',
        'artist' => 'Artiste',
    ]);

    $response->assertForbidden();
    expect(Track::count())->toBe(0);
});

test('admins can update a track', function () {
    $admin = User::factory()->create(['admin' => true]);
    $track = Track::factory()->create(['title' => 'Ancien titre']);

    $response = $this->actingAs($admin)->put(route('tracks.update', $track), [
        'title' => 'Nouveau titre',
        'artist' => $track->artist,
    ]);

    $response->assertRedirect(route('tracks.index'));
    $response->assertSessionHas('success', 'La musique a été modifiée.');

    expect($track->fresh()->title)->toBe('Nouveau titre');
});

test('admins can delete a track', function () {
    $admin = User::factory()->create(['admin' => true]);
    $track = Track::factory()->create();

    $response = $this->actingAs($admin)->delete(route('tracks.destroy', $track));

    $response->assertRedirect();
    $response->assertSessionHas('success', 'La musique a été supprimée.');

    expect(Track::find($track->id))->toBeNull();
});
