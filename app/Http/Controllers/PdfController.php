<?php

namespace App\Http\Controllers;

use App\Models\Tebusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    public function updateFormTebusan(Request $request, string $id)
    {
        $request->validate([
            'file_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        $tebusan = Tebusan::findOrFail($id);

        // Hapus PDF lama jika ada
        if ($tebusan->form_permintaan) {
            Storage::disk('public')->delete($tebusan->form_permintaan);
        }

        // Simpan PDF baru
        $path = $request->file('file_pdf')->store('pdf', 'public');

        // Update kolom form_permintaan
        $tebusan->update([
            'form_permintaan' => $path,
        ]);

        return response()->json([
            'message' => 'Form tebusan berhasil diperbarui',
            'data' => $tebusan,
            'url' => Storage::url($path),
        ], 200);
    }

    public function updateFormSO(Request $request, string $id)
    {
        $request->validate([
            'file_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        $tebusan = Tebusan::findOrFail($id);

        // Hapus PDF lama jika ada
        if ($tebusan->form_so) {
            Storage::disk('public')->delete($tebusan->form_so);
        }

        // Simpan PDF baru
        $path = $request->file('file_pdf')->store('pdf', 'public');

        // Update kolom form_so
        $tebusan->update([
            'form_so' => $path,
        ]);

        return response()->json([
            'message' => 'Form tebusan berhasil diperbarui',
            'data' => $tebusan,
            'url' => Storage::url($path),
        ], 200);
    }

    public function updateFormQT(Request $request, string $id)
    {
        $request->validate([
            'file_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        $tebusan = Tebusan::findOrFail($id);

        // Hapus PDF lama jika ada
        if ($tebusan->form_qt) {
            Storage::disk('public')->delete($tebusan->form_qt);
        }

        // Simpan PDF baru
        $path = $request->file('file_pdf')->store('pdf', 'public');

        // Update kolom form_qt
        $tebusan->update([
            'form_qt' => $path,
        ]);

        return response()->json([
            'message' => 'Form tebusan berhasil diperbarui',
            'data' => $tebusan,
            'url' => Storage::url($path),
        ], 200);
    }
    public function updateBuktiPembayaran(Request $request, string $id)
    {
        $request->validate([
            'file_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        $tebusan = Tebusan::findOrFail($id);

        // Hapus PDF lama jika ada
        if ($tebusan->bukti_pembayaran) {
            Storage::disk('public')->delete($tebusan->bukti_pembayaran);
        }

        // Simpan PDF baru
        $path = $request->file('file_pdf')->store('pdf', 'public');

        // Update kolom bukti_pembayaran
        $tebusan->update([
            'bukti_pembayaran' => $path,
        ]);

        return response()->json([
            'message' => 'Form tebusan berhasil diperbarui',
            'data' => $tebusan,
            'url' => Storage::url($path),
        ], 200);
    }
}
