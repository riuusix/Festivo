<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    // Halaman List Event
    public function index()
    {
        $events = Event::latest()->get();
        return view('admin.events.index', compact('events'));
    }

    // Halaman Form Tambah Event
    public function create()
    {
        return view('admin.events.create');
    }

    // Proses Simpan ke Database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'start_time' => 'required|date',
            'location' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
        ]);

        Event::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5), // Slug otomatis
            'description' => $request->description,
            'start_time' => $request->start_time,
            'location' => $request->location,
            'price' => $request->price,
            'quota' => $request->quota,
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat!');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.edit', compact('event'));
    }

    // 2. Proses Update ke Database
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'start_time' => 'required|date',
            'location' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
        ]);

        $event = Event::findOrFail($id);

        $event->update([
            'name' => $request->name,
            // Slug opsional: mau diupdate juga atau biarkan tetap (biasanya biarkan tetap biar link gak rusak)
            'description' => $request->description,
            'start_time' => $request->start_time,
            'location' => $request->location,
            'price' => $request->price,
            'quota' => $request->quota,
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui! ✏️');
    }

    // 3. Proses Hapus
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus! 🗑️');
    }
}
