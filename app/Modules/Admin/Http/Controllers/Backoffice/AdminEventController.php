<?php

namespace App\Modules\Admin\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $event = Event::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('judul', 'like', '%'.$request->string('search').'%')
                        ->orWhere('subjudul', 'like', '%'.$request->string('search').'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.event', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRequest $request)
    {
        // dd($request->all());
        $pathGambar = $request->file('foto')->store('foto', 'public');

        Event::create([
            'judul' => $request->input('judul'),
            'subjudul' => $request->input('subjudul'),
            'foto' => $pathGambar,
        ]);

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Event berhasil ditambahkan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        $data = $request->safe()->only(['judul', 'subjudul']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }
        // dd($data);
        if (isset($data['foto']) && $event->getOriginal('foto')) {
            Storage::disk('public')->delete($event->getOriginal('foto'));
        }

        $event->update($data);


        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Event berhasil diperbarui');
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

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Event berhasil dihapus');
    }
}