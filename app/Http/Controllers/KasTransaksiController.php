<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KasTransaksiController extends Controller
{
    private function hitungRekap($data)
    {
        $pemasukan = $data->where('kategori', 'Pemasukan')->sum('nominal');
        $pengeluaran = $data->where('kategori', 'Pengeluaran')->sum('nominal');
        $saldo = $pemasukan - $pengeluaran;

        return [
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $saldo,
        ];
    }

    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');

        $query = Transaksi::orderBy('tanggal', 'desc')->orderBy('id', 'desc');
        if (in_array($kategori, ['Pemasukan', 'Pengeluaran'])) {
            $query->where('kategori', $kategori);
        } else {
            $kategori = 'Semua';
        }

        $transaksi = $query->get();
        $rekap = $this->hitungRekap($transaksi);

        if ($request->query('debug') == '1') {
            dd([
                'kategori_aktif' => $kategori,
                'jumlah_data' => $transaksi->count(),
                'rekap' => $rekap,
                'data_pertama' => $transaksi->first(),
            ]);
        }

        return view('kas.laporan_index', [
            'transaksi' => $transaksi,
            'rekap' => $rekap,
            'kategori_aktif' => $kategori,
        ]);
    }

    public function store(Request $request)
    {
        if (!$request->user() || $request->user()->role !== 'bendahara') {
            abort(403, 'Hanya bendahara yang boleh menginput transaksi kas.');
        }

        $request->validate([
            'kode' => 'required|string|max:30|unique:transaksis,kode',
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:200',
            'kategori' => 'required|in:Pemasukan,Pengeluaran',
            'nominal' => 'required|integer|min:1|max:100000000',
        ]);

        Transaksi::create([
            'kode' => strtoupper($request->kode),
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
        ]);

        Log::info('Transaksi kas tersimpan', [
            'kode' => $request->kode,
            'nominal' => $request->nominal,
        ]);

        return redirect('/kas/laporan')->with('sukses', 'Transaksi kas berhasil disimpan ke database.');
    }

    public function show($id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            abort(404, "Data transaksi dengan ID #{$id} tidak ditemukan.");
        }

        return view('kas.detail', compact('transaksi'));
    }

    public function detail($id)
    {
        return $this->show($id);
    }

    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download');

        $query = Transaksi::orderBy('tanggal', 'asc')->orderBy('id', 'asc');
        if (in_array($kategori, ['Pemasukan', 'Pengeluaran'])) {
            $query->where('kategori', $kategori);
        } else {
            $kategori = 'Semua';
        }

        $transaksi = $query->get();
        $rekap = $this->hitungRekap($transaksi);

        $pdf = Pdf::loadView('kas.laporan_pdf', [
            'transaksi' => $transaksi,
            'rekap' => $rekap,
            'kategori_aktif' => $kategori,
            'tanggal_cetak' => date('d-m-Y'),
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan_Kas_Kelompok_' . $kategori . '_' . date('Ymd_His') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($namaFile);
        }

        return $pdf->download($namaFile);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $kategori = $request->query('kategori', 'Semua');

        $query = Transaksi::orderBy('tanggal', 'asc')->orderBy('id', 'asc');
        if (in_array($kategori, ['Pemasukan', 'Pengeluaran'])) {
            $query->where('kategori', $kategori);
        } else {
            $kategori = 'Semua';
        }

        $transaksi = $query->get();
        $rekap = $this->hitungRekap($transaksi);
        $namaFile = 'Laporan_Kas_Kelompok_' . $kategori . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
        ];

        return response()->stream(function () use ($transaksi, $rekap) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['No', 'Kode', 'Tanggal', 'Keterangan', 'Kategori', 'Nominal'], ';');
            foreach ($transaksi as $i => $row) {
                fputcsv($handle, [
                    $i + 1,
                    $row->kode,
                    $row->tanggal,
                    $row->keterangan,
                    $row->kategori,
                    $row->nominal,
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', 'Total Pemasukan', $rekap['pemasukan']], ';');
            fputcsv($handle, ['', '', '', '', 'Total Pengeluaran', $rekap['pengeluaran']], ';');
            fputcsv($handle, ['', '', '', '', 'Saldo Akhir', $rekap['saldo']], ';');

            fclose($handle);
        }, 200, $headers);
    }
}