<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Pelamar;
use App\Models\Pengaturan;
use App\Services\SawCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RankingController extends Controller
{
    public function __construct(private SawCalculatorService $sawService) {}

    public function index(): View
    {
        $pelamar = Pelamar::query()->orderBy('id')->get();
        $kriteria = Kriteria::query()->orderBy('kode')->get();
        $pengaturan = Pengaturan::current();

        $sawResult = $this->sawService->calculate(
            $pelamar,
            $kriteria,
            $pengaturan->kuota_lolos,
            $pengaturan->kuota_cadangan
        );

        return view('pages.ranking', [
            'sawResult' => $sawResult,
            'pengaturan' => $pengaturan,
        ]);
    }

    public function updateKuota(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kuota_lolos' => ['required', 'integer', 'min:1', 'max:500'],
            'kuota_cadangan' => ['required', 'integer', 'min:0', 'max:500'],
        ]);

        Pengaturan::current()->update($validated);

        return redirect()->route('ranking.index')->with('alert', [
            'type' => 'success',
            'message' => "Alokasi kuota berhasil diperbarui (Lolos: {$validated['kuota_lolos']}, Cadangan: {$validated['kuota_cadangan']}).",
        ]);
    }

    public function exportExcel(): StreamedResponse
    {
        $pelamar = Pelamar::query()->orderBy('id')->get();
        $kriteria = Kriteria::query()->orderBy('kode')->get();
        $pengaturan = Pengaturan::current();

        $sawResult = $this->sawService->calculate(
            $pelamar,
            $kriteria,
            $pengaturan->kuota_lolos,
            $pengaturan->kuota_cadangan
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Hasil Ranking SAW');

        $sheet->fromArray([
            'Peringkat',
            'Nama Lengkap',
            'NIK',
            'Kecamatan',
            'Nilai Ujian (C1)',
            'Pengalaman Survei (C2)',
            'Skor CAPI (C3)',
            'Pendidikan (C4)',
            'Jarak Wilayah KM (C5)',
            'Nilai Preferensi (V)',
            'Status Rekomendasi',
            'Tie-Breaker Aktif',
        ], null, 'A1');

        $sheet->getStyle('A1:L1')->getFont()->setBold(true);

        foreach ($sawResult['ranking'] as $idx => $r) {
            $rowNum = $idx + 2;
            $sheet->setCellValue("A{$rowNum}", $r['ranking']);
            $sheet->setCellValue("B{$rowNum}", $r['nama']);
            $sheet->setCellValueExplicit("C{$rowNum}", (string) $r['nik'], DataType::TYPE_STRING);
            $sheet->setCellValue("D{$rowNum}", $r['kecamatan']);
            $sheet->setCellValue("E{$rowNum}", $r['rawApplicant']['C1']);
            $sheet->setCellValue("F{$rowNum}", $r['rawApplicant']['C2']);
            $sheet->setCellValue("G{$rowNum}", $r['rawApplicant']['C3']);
            $sheet->setCellValue("H{$rowNum}", $r['rawApplicant']['pendidikan']);
            $sheet->setCellValue("I{$rowNum}", $r['rawApplicant']['C5']);
            $sheet->setCellValue("J{$rowNum}", number_format($r['scoreV'], 4, '.', ''));
            $sheet->setCellValue("K{$rowNum}", $r['status']);
            $sheet->setCellValue("L{$rowNum}", $r['isTie'] ? 'Ya' : 'Tidak');
        }

        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'Hasil_Ranking_Mitra_BPS_Subang_'.now()->format('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
