<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ViolationController extends Controller
{
    public function index()
    {
        $violations = Violation::with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($violations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggar'    => 'required|string|max:255',
            'no_polisi'         => 'required|string|max:20',
            'jenis_pelanggaran' => 'required|in:tidak_pakai_helm,helm_tidak_standar',
            'tanggal_kejadian'  => 'required|date',
            'lokasi'            => 'required|string|max:255',
            'foto_bukti'        => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'denda'             => 'required|integer|min:0',
            'status'            => 'required|in:proses,lunas,banding',
        ]);

        $data = $request->except('foto_bukti');

        if ($request->hasFile('foto_bukti')) {
            $data['foto_bukti'] = $request->file('foto_bukti')
                ->store('violations', 'public');
        }

        $violation = Violation::create($data);
        $violation->load('user:id,name');

        return response()->json($violation, 201);
    }

    public function show(string $id)
    {
        $violation = Violation::with('user:id,name')->findOrFail($id);
        return response()->json($violation);
    }

    public function update(Request $request, string $id)
    {
        $violation = Violation::findOrFail($id);

        $request->validate([
            'nama_pelanggar'    => 'sometimes|string|max:255',
            'no_polisi'         => 'sometimes|string|max:20',
            'jenis_pelanggaran' => 'sometimes|in:tidak_pakai_helm,helm_tidak_standar',
            'tanggal_kejadian'  => 'sometimes|date',
            'lokasi'            => 'sometimes|string|max:255',
            'foto_bukti'        => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'denda'             => 'sometimes|integer|min:0',
            'status'            => 'sometimes|in:proses,lunas,banding',
        ]);

        $data = $request->except('foto_bukti');

        if ($request->hasFile('foto_bukti')) {
            if ($violation->foto_bukti) {
                Storage::disk('public')->delete($violation->foto_bukti);
            }
            $data['foto_bukti'] = $request->file('foto_bukti')
                ->store('violations', 'public');
        }

        $violation->update($data);
        $violation->load('user:id,name');

        return response()->json($violation);
    }

    public function destroy(string $id)
    {
        $violation = Violation::findOrFail($id);

        if ($violation->foto_bukti) {
            Storage::disk('public')->delete($violation->foto_bukti);
        }

        $violation->delete();
        return response()->json(['message' => 'Pelanggaran berhasil dihapus']);
    }
}