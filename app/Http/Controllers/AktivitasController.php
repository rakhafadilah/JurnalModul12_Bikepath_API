<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAktivitasRequest;
use App\Http\Requests\UpdateAktivitasRequest;
use App\Models\Aktivitas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class AktivitasController extends Controller
{
    /** Cari aktivitas + cek kepemilikan: admin boleh semua, user hanya miliknya. */
    private function findOwned(Request $request, int|string $id): Aktivitas
    {
        $a = Aktivitas::with(['jalur:id,nama,kota,tingkat_kesulitan', 'user:id,name'])->find($id);
        abort_if(! $a, 404, 'Aktivitas tidak ditemukan');
        abort_unless(
            $request->user()->isAdmin() || $a->user_id === $request->user()->id,
            403,
            'Data ini bukan milik Anda.'
        );

        return $a;
    }

    private function speed(float $km, int $menit): float
    {
        return round(min($km / ($menit / 60), 999.99), 2);
    }

    public function index(Request $request): JsonResponse
    {
        $q = Aktivitas::with(['jalur:id,nama,kota,tingkat_kesulitan', 'user:id,name'])
            ->orderByDesc('tanggal')->orderByDesc('id');

        if (! $request->user()->isAdmin()) {
            $q->where('user_id', $request->user()->id);
        }
        if ($request->filled('jalur_sepeda_id')) {
            $q->where('jalur_sepeda_id', $request->query('jalur_sepeda_id'));
        }

        return response()->json(['data' => $q->get()]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        return response()->json(['data' => $this->findOwned($request, $id)]);
    }

    public function store(StoreAktivitasRequest $request): JsonResponse
    {
        $data = $request->safe()->except('bukti');
        $data['user_id'] = $request->user()->id;
        $data['kecepatan_rata'] = $this->speed((float) $data['jarak_km'], (int) $data['durasi_menit']);

        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $data['bukti_path'] = $file->store('bukti', 'local');
            $data['bukti_name'] = $file->getClientOriginalName();
        }

        $a = Aktivitas::create($data);

        return response()->json([
            'message' => 'Aktivitas berhasil ditambahkan',
            'data' => $a->load(['jalur:id,nama,kota,tingkat_kesulitan', 'user:id,name']),
        ], 201);
    }

    public function update(UpdateAktivitasRequest $request, int $id): JsonResponse
    {
        $a = $this->findOwned($request, $id);
        $data = $request->safe()->except(['bukti', 'remove_bukti']);
        $data['kecepatan_rata'] = $this->speed((float) $data['jarak_km'], (int) $data['durasi_menit']);

        if ($request->hasFile('bukti')) {
            if ($a->bukti_path) {
                Storage::disk('local')->delete($a->bukti_path);
            }
            $file = $request->file('bukti');
            $data['bukti_path'] = $file->store('bukti', 'local');
            $data['bukti_name'] = $file->getClientOriginalName();
        } elseif ($request->boolean('remove_bukti') && $a->bukti_path) {
            Storage::disk('local')->delete($a->bukti_path);
            $data['bukti_path'] = null;
            $data['bukti_name'] = null;
        }

        $a->update($data);

        return response()->json([
            'message' => 'Aktivitas berhasil diperbarui',
            'data' => $a->fresh(['jalur:id,nama,kota,tingkat_kesulitan', 'user:id,name']),
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $a = $this->findOwned($request, $id);
        if ($a->bukti_path) {
            Storage::disk('local')->delete($a->bukti_path);
        }
        $a->delete();

        return response()->json(['message' => 'Aktivitas berhasil dihapus']);
    }

    public function bukti(Request $request, int $id): Response
    {
        $a = $this->findOwned($request, $id);
        abort_if(! $a->bukti_path || ! Storage::disk('local')->exists($a->bukti_path), 404, 'Bukti tidak ditemukan');

        return Storage::disk('local')->response($a->bukti_path, $a->bukti_name, [], 'inline');
    }
}
