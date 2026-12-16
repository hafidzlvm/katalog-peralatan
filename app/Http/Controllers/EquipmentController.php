<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    /**
     * Halaman daftar — data diambil di sisi browser melalui fetch() ke /api/equipment.
     */
    public function index(Request $request): View
    {
        return view('equipment.index', [
            'isViewer' => ! $request->user()?->isAdmin(),
        ]);
    }

    public function create(): View
    {
        return view('equipment.form', [
            'equipment' => null,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        Equipment::create($request->validated());

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('equipment.form', [
            'equipment' => $equipment,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validated());

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Peralatan berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Peralatan berhasil dihapus.');
    }
}
