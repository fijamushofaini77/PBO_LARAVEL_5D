<?php

namespace App\Http\Controllers;

use App\Enums\MedicationType;
use App\Models\Medication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;

class MedicationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $medications = Medication::where('user_id', $user->id)
            ->withCount('medicationLogs')
            ->get();

        return view('medications.index', compact('medications'));
    }

    public function create(): View
    {
        return view('medications.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', new Enum(MedicationType::class)],
            'dosage' => ['required', 'string', 'max:50'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama obat wajib diisi.',
            'type.required' => 'Jenis obat wajib dipilih.',
            'dosage.required' => 'Dosis pemakaian wajib diisi.',
            'is_active.required' => 'Status konsumsi wajib dipilih.',
        ]);

        $data['user_id'] = $user->id;
        $data['is_active'] = $request->boolean('is_active');

        Medication::create($data);

        return redirect()->route('medications.index')
            ->with('success', 'Obat atau suplemen berhasil ditambahkan.');
    }

    public function edit(Medication $medication): View
    {
        return view('medications.edit', compact('medication'));
    }

    public function update(Request $request, Medication $medication): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', new Enum(MedicationType::class)],
            'dosage' => ['required', 'string', 'max:50'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $medication->update($data);

        return redirect()->route('medications.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Medication $medication): RedirectResponse
    {
        $medication->delete();

        return redirect()->route('medications.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}
