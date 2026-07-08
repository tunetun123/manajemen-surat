<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportController extends Controller
{
    public function downloadTemplateSuratMasuk()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_surat_masuk.csv"',
        ];

        $columns = [
            'nomor_agenda',
            'nomor_surat',
            'tanggal_surat (YYYY-MM-DD)',
            'tanggal_terima (YYYY-MM-DD)',
            'pengirim',
            'perihal',
            'ringkasan',
            'sifat_surat (Biasa/Penting/Rahasia)',
            'kode_kategori',
            'nama_file_lampiran',
        ];

        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            // Example row
            fputcsv($file, [
                'AG-001',
                '001/SM/2026',
                '2026-07-01',
                '2026-07-02',
                'Dinas Kesehatan',
                'Undangan Rapat Koordinasi',
                'Rapat koordinasi bulanan',
                'Biasa',
                'UM',
                'undangan_dinkes.pdf'
            ]);
            
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    public function downloadTemplateSuratKeluar()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_surat_keluar.csv"',
        ];

        $columns = [
            'nomor_surat',
            'tanggal_surat (YYYY-MM-DD)',
            'tujuan',
            'perihal',
            'isi_ringkas',
            'sifat_surat (Biasa/Penting/Rahasia)',
            'kode_kategori',
            'nama_file_lampiran',
        ];

        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            // Example row
            fputcsv($file, [
                '001/SK/2026',
                '2026-07-01',
                'RSUD Undata',
                'Surat Balasan',
                'Balasan rapat koordinasi',
                'Biasa',
                'UM',
                'balasan_rapat.pdf'
            ]);
            
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
