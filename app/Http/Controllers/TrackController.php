<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Inertia\Inertia;
use Inertia\Response;

class TrackController extends Controller
{
    public function index(): Response
    {
        $tracks = Track::where('display', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
        ]);
    }

    public function create()
{
    return Inertia::render('Tracks/Create');
}

//create
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'artist' => ['required', 'string', 'min:2', 'max:255'],
    ]);

    Track::create($validated);

    return redirect()->route('tracks.index');
}

//update
public function update(Request $request, Track $track)
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'artist' => ['required', 'string', 'min:2', 'max:255'],
    ]);

    $track->update($validated);

    return redirect()->route('tracks.index');
}

//delete
public function destroy(Track $track)
{
    $track->delete();

    return redirect()->back();
}
}
