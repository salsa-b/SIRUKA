<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()
            ->withCount('rooms')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create', ['facility' => new Facility]);
    }

    public function store(Request $request): RedirectResponse
    {
        $facility = Facility::create($request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:facilities,name'],
            'description' => ['nullable', 'string'],
        ]));

        return redirect()->route('admin.facilities.show', $facility)
            ->with('status', 'Data fasilitas berhasil ditambahkan.');
    }

    public function show(Facility $facility): View
    {
        $facility->load([
            'rooms' => fn ($query) => $query->orderBy('building')->orderBy('name'),
        ]);

        return view('admin.facilities.show', compact('facility'));
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $facility->update($request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('facilities', 'name')->ignore($facility),
            ],
            'description' => ['nullable', 'string'],
        ]));

        return redirect()->route('admin.facilities.show', $facility)
            ->with('status', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Data fasilitas berhasil dihapus.');
    }
}
