<?php

namespace App\Http\Controllers;

use App\Models\ItemTebusan;
use App\Models\Tebusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TebusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getAllTebusanDraft(){
    try {
        $tebusan = ItemTebusan::join('item', 'item_tebusan.id_item', '=', 'item.id')
            ->join('tebusan', 'item_tebusan.id_tebusan', '=', 'tebusan.id')
            ->join('perusahaan', 'tebusan.id_perusahaan', '=', 'perusahaan.id')
            ->join('users', 'tebusan.created_by', '=', 'users.id')
            ->select(
                'item_tebusan.*',
                'item.nama_item',
                'item.kemasan',
                'item.harga_tebus',
                'tebusan.id_perusahaan',
                'tebusan.tanggal_tebus',
                'tebusan.status',
                'tebusan.nomor_sh',
                'tebusan.nomor_tebusan',
                'tebusan.metode_tebusan',
                'tebusan.created_by',
                'perusahaan.nama as nama_perusahaan',
                'users.name as nama_user'
            )
            ->get()
            ->groupBy('id_tebusan')
            ->map(function ($items, $id_tebusan) {
                $first = $items->first();

                return [
                    'id_tebusan' => $id_tebusan,
                    'id_perusahaan' => $first->id_perusahaan,
                    'nama_perusahaan' => $first->nama_perusahaan,
                    'tanggal_tebus' => $first->tanggal_tebus,
                    'nomor_sh' => $first->nomor_sh,
                    'nomor_tebusan' => $first->nomor_tebusan,
                    'metode_tebusan' => $first->metode_tebusan,
                    'status' => $first->status,
                    'created_by' => $first->created_by,
                    'nama_user' => $first->nama_user,
                    'items' => $items->map(function ($item) {
                        return [
                            'id_item' => $item->id_item,
                            'nama_item' => $item->nama_item,
                            'kemasan' => $item->kemasan,
                            'harga_tebus' => $item->harga_tebus,
                            'jumlah' => $item->jumlah,
                        ];
                    })->values()
                ];
            })->values();

        return response()->json([
            'message' => 'Data ditemukan',
            'success' => true,
            'data' => $tebusan
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => $e->getMessage(),
            'success' => false
        ], 500);
    }
}

public function getTebusanDraftById(string $id)
{
    try {
        $tebusan = ItemTebusan::join('item', 'item_tebusan.id_item', '=', 'item.id')
            ->join('tebusan', 'item_tebusan.id_tebusan', '=', 'tebusan.id')
            ->join('perusahaan', 'tebusan.id_perusahaan', '=', 'perusahaan.id')
            ->join('users', 'tebusan.created_by', '=', 'users.id')
            ->where('tebusan.id', $id) // Filter berdasarkan ID tebusan
            ->select(
                'item_tebusan.*',
                'item.nama_item',
                'item.kemasan',
                'item.harga_tebus',
                'tebusan.id as id_tebusan',
                'tebusan.id_perusahaan',
                'tebusan.tanggal_tebus',
                'tebusan.status',
                'tebusan.nomor_sh',
                'tebusan.nomor_tebusan',
                'tebusan.metode_tebusan',
                'tebusan.created_by',
                'perusahaan.nama as nama_perusahaan',
                'users.name as nama_user'
            )
            ->get();

        if ($tebusan->isEmpty()) {
            return response()->json([
                'message' => 'Data tebusan tidak ditemukan',
                'success' => false
            ], 404);
        }

        $first = $tebusan->first();

        $data = [
            'id_tebusan' => $first->id_tebusan,
            'id_perusahaan' => $first->id_perusahaan,
            'nama_perusahaan' => $first->nama_perusahaan,
            'tanggal_tebus' => $first->tanggal_tebus,
            'nomor_sh' => $first->nomor_sh,
            'nomor_tebusan' => $first->nomor_tebusan,
            'metode_tebusan' => $first->metode_tebusan,
            'status' => $first->status,
            'created_by' => $first->created_by,
            'nama_user' => $first->nama_user,
            'items' => $tebusan->map(function ($item) {
                return [
                    'id_item' => $item->id_item,
                    'nama_item' => $item->nama_item,
                    'kemasan' => $item->kemasan,
                    'harga_tebus' => $item->harga_tebus,
                    'jumlah' => $item->jumlah,
                ];
            })->values()
        ];

        return response()->json([
            'message' => 'Data ditemukan',
            'success' => true,
            'data' => $data
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => $e->getMessage(),
            'success' => false
        ], 500);
    }
}



   public function createTebusanDraft(Request $request)
{
    try {
        $validated = $request->validate([
            'nama_pt' => 'required',
            'nomor_sh' => 'required',
            'metode_tebusan' => 'required',
            'tanggal_tebus' => 'required',
            'status'=>'required',

            'items' => 'required|array|min:1',
            'items.*.id_item' => 'required|exists:item,id',
            'items.*.jumlah' => 'required|numeric|min:1',
        ]);

        $result = DB::transaction(function () use ($validated) {

            // Mapping nama_pt menjadi id_perusahaan
            $dataTebusan = collect($validated)
                ->except('items')
                ->toArray();

            $dataTebusan['id_perusahaan'] = $dataTebusan['nama_pt'];

            $dataTebusan['created_by'] = Auth::user()->id;

            unset($dataTebusan['nama_pt']);

            // Simpan tebusan
            $tebusan = Tebusan::create($dataTebusan);

            // Simpan banyak item
            $items = $tebusan->itemTebusan()->createMany(
                $validated['items']
            );

            return [
                'tebusan' => $tebusan,
                'items' => $items,
            ];
        });

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'success' => true,
            'data_tebusan' => $result['tebusan'],
            'data_item' => $result['items'],
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Data gagal disimpan '.$e->getMessage(),
            'success' => false,
        ], 500);
    }
}

public function updateTebusan(Request $request, string $id)
{
    try {
        $validated = $request->validate([
            'nama_pt' => 'required',
            'nomor_sh' => 'required',
            'metode_tebusan' => 'required',
            'tanggal_tebus' => 'required',
            'status' => 'required',

            'items' => 'required|array|min:1',
            'items.*.id_item' => 'required|exists:item,id',
            'items.*.jumlah' => 'required|numeric|min:1',
        ]);

        $result = DB::transaction(function () use ($validated, $id) {

            // Cari data tebusan
            $tebusan = Tebusan::findOrFail($id);

            // Mapping nama_pt menjadi id_perusahaan
            $dataTebusan = collect($validated)
                ->except('items')
                ->toArray();

            $dataTebusan['id_perusahaan'] = $dataTebusan['nama_pt'];

            unset($dataTebusan['nama_pt']);

            // Update data tebusan
            $tebusan->update($dataTebusan);

            // Hapus seluruh item lama
            $tebusan->itemTebusan()->delete();

            // Insert seluruh item terbaru
            $items = $tebusan->itemTebusan()->createMany(
                $validated['items']
            );

            return [
                'tebusan' => $tebusan->fresh(),
                'items' => $items,
            ];
        });

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'success' => true,
            'data_tebusan' => $result['tebusan'],
            'data_item' => $result['items'],
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Data gagal diperbarui '.$e->getMessage(),
            'success' => false,
        ], 500);
    }
}



public function updateTebusanDraft(Request $request, $id)
{
    DB::beginTransaction();

    try {
        $validated = $request->validate([
            'nomor_tebusan' => 'nullable',
            'status' => 'required',
        ]);

        $tebusan = Tebusan::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();

        if (
    $validated['status'] === 'menunggu_so' &&
    (empty($tebusan->nomor_tebusan) || $tebusan->nomor_tebusan === '-')
) {

            // Ambil data tebusan
            $nomorSH = $tebusan->nomor_sh;
            $idPerusahaan = $tebusan->id_perusahaan;
            $tanggalTebusan = Carbon::parse($tebusan->tanggal_tebus);

            // 1. Tentukan kode berdasarkan nomor SH
            $kodeSH = [
                1 => 'RET',
                2 => 'IND',
                3 => 'KAM',
            ];

            if (!isset($kodeSH[$nomorSH])) {
                throw new \Exception('Nomor SH tidak valid.');
            }

            $kode = $kodeSH[$nomorSH];

            // 2. Tentukan kode perusahaan
            $kodePerusahaan = [
                1 => 'SO-SJR',
                2 => 'SO-CBF',
            ];

            if (!isset($kodePerusahaan[$idPerusahaan])) {
                throw new \Exception('Perusahaan tidak valid.');
            }

            $perusahaan = $kodePerusahaan[$idPerusahaan];

            // 3. Bulan Romawi
            $bulanRomawi = [
                1 => 'I',
                2 => 'II',
                3 => 'III',
                4 => 'IV',
                5 => 'V',
                6 => 'VI',
                7 => 'VII',
                8 => 'VIII',
                9 => 'IX',
                10 => 'X',
                11 => 'XI',
                12 => 'XII',
            ];

            $bulan = $bulanRomawi[$tanggalTebusan->month];
            $tahun = $tanggalTebusan->year;

            // 4. Cari nomor urut terakhir pada tahun yang sama
            $prefix = "%/{$tahun}";

            $lastTebusan = Tebusan::where('status', 'menunggu_so')
    ->where('id', '!=', $tebusan->id)
    ->whereNotNull('nomor_tebusan')
    ->where('nomor_tebusan', 'like', "%/{$tahun}")
    ->orderByRaw("
        CAST(SPLIT_PART(nomor_tebusan, '/', 1) AS INTEGER) DESC
    ")
    ->lockForUpdate()
    ->first();

            $nomorUrut = $lastTebusan
                ? ((int) explode('/', $lastTebusan->nomor_tebusan)[0] + 1)
                : 1;

            $nomorUrut = str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

            // 5. Generate nomor tebusan
            $nomorTebusan = "{$nomorUrut}/{$kode}/{$perusahaan}/{$bulan}/{$tahun}";

            $tebusan->nomor_tebusan = $nomorTebusan;
        } elseif ($validated['status'] === 'reject') {

            $tebusan->nomor_tebusan = '-';

        }

        $tebusan->status = $validated['status'];
        $tebusan->save();

        DB::commit();

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'success' => true,
            'data' => $tebusan,
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'message' => 'Data gagal diperbarui ' . $e->getMessage(),
            'success' => false,
        ], 500);
    }
}

    public function destroy(string $id)
{
    try {
        DB::beginTransaction();

        // Hapus data item_tebusan berdasarkan id_tebusan
        ItemTebusan::where('id_tebusan', $id)->delete();

        // Hapus data tebusan berdasarkan id
        $deleted = Tebusan::where('id', $id)->delete();

        if ($deleted === 0) {
            DB::rollBack();

            return response()->json([
                'message' => 'Data tidak ditemukan',
                'status' => 404,
            ], 404);
        }

        DB::commit();

        return response()->json([
            'message' => 'Data berhasil dihapus',
            'status' => 200,
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'message' => 'Error: ' . $e->getMessage(),
            'status' => 500,
        ], 500);
    }
}
}
