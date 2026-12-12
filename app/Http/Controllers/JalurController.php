<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJalurRequest;
use App\Http\Requests\UpdateJalurRequest;
use App\Models\JalurSepeda;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class JalurController extends Controller
{
    private function find(int|string $id): JalurSepeda
    {
        $jalur = JalurSepeda::find($id);
        abort_if(! $jalur, 404, 'Jalur tidak ditemukan');

        return $jalur;
    }

    private function onlyAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'Hanya admin yang boleh mengelola jalur.');
    }

    public function index(Request $request): JsonResponse
    {
        $q = JalurSepeda::withCount('aktivitas')->orderBy('nama');

        if ($request->filled('search')) {
            $s = $request->query('search');
            $q->where(function ($w) use ($s) {
                $w->where('nama', 'like', "%{$s}%")->orWhere('kota', 'like', "%{$s}%");
            });
        }
        if ($request->filled('tingkat_kesulitan')) {
            $q->where('tingkat_kesulitan', $request->query('tingkat_kesulitan'));
        }

        return response()->json(['data' => $q->get()]);
    }

    public function show(int $id): JsonResponse
    {
        $jalur = $this->find($id);
        $jalur->loadCount('aktivitas');

        return response()->json(['data' => $jalur]);
    }

    public function store(StoreJalurRequest $request): JsonResponse
    {
        $this->onlyAdmin($request);
        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $data['foto_path'] = $file->store('jalur', 'local');
            $data['foto_name'] = $file->getClientOriginalName();
        }

        $jalur = JalurSepeda::create($data);

        return response()->json(['message' => 'Jalur berhasil ditambahkan', 'data' => $jalur->fresh()], 201);
    }

    public function update(UpdateJalurRequest $request, int $id): JsonResponse
    {
        $this->onlyAdmin($request);
        $jalur = $this->find($id);
        $data = $request->safe()->except(['foto', 'remove_foto']);

        if ($request->hasFile('foto')) {
            if ($jalur->foto_path) {
                Storage::disk('local')->delete($jalur->foto_path);
            }
            $file = $request->file('foto');
            $data['foto_path'] = $file->store('jalur', 'local');
            $data['foto_name'] = $file->getClientOriginalName();
        } elseif ($request->boolean('remove_foto') && $jalur->foto_path) {
            Storage::disk('local')->delete($jalur->foto_path);
            $data['foto_path'] = null;
            $data['foto_name'] = null;
        }

        $jalur->update($data);

        return response()->json(['message' => 'Jalur berhasil diperbarui', 'data' => $jalur->fresh()]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->onlyAdmin($request);
        $jalur = $this->find($id);

        if ($jalur->aktivitas()->exists()) {
            return response()->json([
                'message' => 'Jalur tidak bisa dihapus karena masih dipakai oleh aktivitas.',
            ], 409);
        }

        if ($jalur->foto_path) {
            Storage::disk('local')->delete($jalur->foto_path);
        }
        $jalur->delete();

        return response()->json(['message' => 'Jalur berhasil dihapus']);
    }

    public function foto(int $id): Response
    {
        $jalur = $this->find($id);
        abort_if(! $jalur->foto_path || ! Storage::disk('local')->exists($jalur->foto_path), 404, 'Foto tidak ditemukan');

        return Storage::disk('local')->response($jalur->foto_path, $jalur->foto_name, [], 'inline');
    }
}
