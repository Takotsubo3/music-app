<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $apiKeys = request()->user()->apiKeys()->latest()->get();

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys,
            'newApiKey' => session('newApiKey'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('ApiKeys/Create');
    }

    /**
     * Show the API tester page.
     */
    public function test()
    {
        return Inertia::render('ApiKeys/Test');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $key = Str::random(60);

        $request->user()->apiKeys()->create([
            'uuid' => 'key-'.Str::uuid(),
            'name' => $request->name,
            'key' => hash('sha256', $key),
        ]);

        return redirect()->route('api-keys.index')
            ->with('success', 'Clé API créée.')
            ->with('newApiKey', $key);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== request()->user()->id) {
            abort(403);
        }

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ApiKey $apiKey)
    {
        if ($apiKey->user_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->name = $request->name;
        $apiKey->save();

        return redirect()->route('api-keys.index')
            ->with('success', 'Clé API modifiée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ApiKey $apiKey)
    {
        if ($apiKey->user_id !== $request->user()->id) {
            abort(403);
        }

        $apiKey->delete();

        return redirect()->back()->with('success', 'Clé API supprimée.');
    }
}
