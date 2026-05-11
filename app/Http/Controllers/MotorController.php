<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MotorController extends Controller
{
    // GET /api/motors
    public function index(): JsonResponse
    {
        $motors = Motor::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil diambil',
            'data'    => $motors
        ]);
    }

    // POST /api/motors
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_motor'   => 'required|string|max:255',
            'merk'         => 'required|string|max:255',
            'thn_produksi' => 'required|integer|between:1900,2099',
            'bahan_bakar'  => 'required|in:Bensin,Solar,Listrik,Hybrid',
            'harga'        => 'required|numeric|min:0',
        ]);

        $motor = Motor::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil disimpan',
            'data'    => $motor
        ], 201);
    }

    // GET /api/motors/{id}
    public function show(string $id): JsonResponse
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json([
                'success' => false,
                'message' => 'Data motor tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $motor
        ]);
    }

    // PUT/PATCH /api/motors/{id}
    public function update(Request $request, string $id): JsonResponse
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json([
                'success' => false,
                'message' => 'Data motor tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_motor'   => 'sometimes|required|string|max:255',
            'merk'         => 'sometimes|required|string|max:255',
            'thn_produksi' => 'sometimes|required|integer|between:1900,2099',
            'bahan_bakar'  => 'sometimes|required|in:Bensin,Solar,Listrik,Hybrid',
            'harga'        => 'sometimes|required|numeric|min:0',
        ]);

        $motor->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil diperbarui',
            'data'    => $motor
        ]);
    }

    // DELETE /api/motors/{id}
    public function destroy(string $id): JsonResponse
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json([
                'success' => false,
                'message' => 'Data motor tidak ditemukan'
            ], 404);
        }

        $motor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil dihapus'
        ]);
    }
}namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MotorController extends Controller
{
    // GET /api/motors
    public function index(): JsonResponse
    {
        $motors = Motor::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil diambil',
            'data'    => $motors
        ]);
    }

    // POST /api/motors
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_motor'   => 'required|string|max:255',
            'merk'         => 'required|string|max:255',
            'thn_produksi' => 'required|integer|between:1900,2099',
            'bahan_bakar'  => 'required|in:Bensin,Solar,Listrik,Hybrid',
            'harga'        => 'required|numeric|min:0',
        ]);

        $motor = Motor::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil disimpan',
            'data'    => $motor
        ], 201);
    }

    // GET /api/motors/{id}
    public function show(string $id): JsonResponse
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json([
                'success' => false,
                'message' => 'Data motor tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $motor
        ]);
    }

    // PUT/PATCH /api/motors/{id}
    public function update(Request $request, string $id): JsonResponse
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json([
                'success' => false,
                'message' => 'Data motor tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_motor'   => 'sometimes|required|string|max:255',
            'merk'         => 'sometimes|required|string|max:255',
            'thn_produksi' => 'sometimes|required|integer|between:1900,2099',
            'bahan_bakar'  => 'sometimes|required|in:Bensin,Solar,Listrik,Hybrid',
            'harga'        => 'sometimes|required|numeric|min:0',
        ]);

        $motor->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil diperbarui',
            'data'    => $motor
        ]);
    }

    // DELETE /api/motors/{id}
    public function destroy(string $id): JsonResponse
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json([
                'success' => false,
                'message' => 'Data motor tidak ditemukan'
            ], 404);
        }

        $motor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil dihapus'
        ]);
    }
}