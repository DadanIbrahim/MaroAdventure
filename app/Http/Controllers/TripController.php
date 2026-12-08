<?php

namespace App\Http\Controllers;

use App\Models\Mountain;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TripController extends Controller
{
    public function index()
    {
        $trips = Trip::with('mountain')->latest()->get();

        return view('backend.trips.index', compact('trips'));
    }

    public function create()
    {
        $mountains = Mountain::where('status', 1)->get();

        return view('backend.trips.create', compact('mountains'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mountain_id' => 'required|exists:mountains,id',
            'name' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'price' => 'required|string', // String because it will contain Rp/dots
            'status' => 'required|boolean',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:15360',
            'itinerary_json' => 'nullable|string',
            'facilities_include_text' => 'nullable|string',
            'facilities_exclude_text' => 'nullable|string',
            'packing_list_text' => 'nullable|string',
        ]);

        $data = $request->except([
            'image',
            'price',
            'itinerary_json',
            'facilities_include_text',
            'facilities_exclude_text',
            'packing_list_text',
        ]);

        // Convert formatted price "Rp 1.500.000" to integer 1500000
        $data['price'] = (int) preg_replace('/[^0-9]/', '', $request->price);
        $data = array_merge($data, $this->parseTripDetails($request));

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $data['image'] = $this->storePublicFile($request->file('image'), 'trips');
        }

        Trip::create($data);

        $prefix = request()->routeIs('superadmin.*') ? 'superadmin' : 'admin';

        return redirect()->route($prefix.'.trips.index')->with('success', 'Paket Trip berhasil ditambahkan.');
    }

    public function edit(Trip $trip)
    {
        $mountains = Mountain::all();

        return view('backend.trips.edit', compact('trip', 'mountains'));
    }

    public function update(Request $request, Trip $trip)
    {
        $request->validate([
            'mountain_id' => 'required|exists:mountains,id',
            'name' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'price' => 'required|string',
            'status' => 'required|boolean',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:15360',
            'itinerary_json' => 'nullable|string',
            'facilities_include_text' => 'nullable|string',
            'facilities_exclude_text' => 'nullable|string',
            'packing_list_text' => 'nullable|string',
        ]);

        $data = $request->except([
            'image',
            'price',
            'itinerary_json',
            'facilities_include_text',
            'facilities_exclude_text',
            'packing_list_text',
        ]);

        // Convert formatted price "Rp 1.500.000" to integer 1500000
        $data['price'] = (int) preg_replace('/[^0-9]/', '', $request->price);
        $data = array_merge($data, $this->parseTripDetails($request));

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($trip->image) {
                Storage::disk('public')->delete($trip->image);
            }
            $data['image'] = $this->storePublicFile($request->file('image'), 'trips');
        }

        $trip->update($data);

        $prefix = request()->routeIs('superadmin.*') ? 'superadmin' : 'admin';

        return redirect()->route($prefix.'.trips.index')->with('success', 'Paket Trip berhasil diperbarui.');
    }

    /**
     * Parse structured itinerary JSON and line-separated facilities/packing lists.
     *
     * @return array<string, mixed>
     */
    private function parseTripDetails(Request $request): array
    {
        $itinerary = null;
        if ($request->filled('itinerary_json')) {
            $decoded = json_decode($request->input('itinerary_json'), true);
            if (is_array($decoded)) {
                $cleanedDays = [];
                foreach ($decoded as $day) {
                    $dayTitle = trim((string) ($day['day_title'] ?? ''));
                    $activities = [];
                    foreach ($day['activities'] ?? [] as $act) {
                        $time = trim((string) ($act['time'] ?? ''));
                        $title = trim((string) ($act['title'] ?? ''));
                        $desc = trim((string) ($act['description'] ?? ''));
                        if ($time !== '' || $title !== '' || $desc !== '') {
                            $activities[] = [
                                'time' => $time,
                                'title' => $title,
                                'description' => $desc,
                            ];
                        }
                    }
                    if ($dayTitle !== '' || ! empty($activities)) {
                        $cleanedDays[] = [
                            'day_title' => $dayTitle,
                            'activities' => $activities,
                        ];
                    }
                }
                if (! empty($cleanedDays)) {
                    $itinerary = $cleanedDays;
                }
            }
        }

        return [
            'itinerary' => $itinerary,
            'facilities_include' => $this->parseLines($request->input('facilities_include_text')),
            'facilities_exclude' => $this->parseLines($request->input('facilities_exclude_text')),
            'packing_list' => $this->parseLines($request->input('packing_list_text')),
        ];
    }

    /**
     * Split textarea lines into a clean non-empty string array, or null if empty.
     *
     * @return array<int, string>|null
     */
    private function parseLines(?string $text): ?array
    {
        if ($text === null || trim($text) === '') {
            return null;
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $cleaned = array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));

        return ! empty($cleaned) ? $cleaned : null;
    }

    public function destroy(Trip $trip)
    {
        if ($trip->image) {
            Storage::disk('public')->delete($trip->image);
        }

        $trip->delete();

        $prefix = request()->routeIs('superadmin.*') ? 'superadmin' : 'admin';

        return redirect()->route($prefix.'.trips.index')->with('success', 'Paket Trip berhasil dihapus.');
    }
}
