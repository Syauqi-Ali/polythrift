<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Event::all()->toResourceCollection();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'foto' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data = $request->only('judul', 'subjudul', 'foto');
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('event-photos', 'public');
        }

        $event = Event::create($data);

        return $event->toResource();
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return $event->toResource();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'foto' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data = $request->only('judul', 'subjudul');
        $oldPhoto = $event->foto;
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('event-photos', 'public');
        }

        $event->update($data);
        if (isset($data['foto']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return $event->toResource();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        if ($event->foto) {
            Storage::disk('public')->delete($event->foto);
        }

        $event->delete();

        return response()->noContent();
    }
}
