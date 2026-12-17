<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ExportController extends Controller
{
    public function dokterPdf()
    {
        $dokters = User::with('poli')->where('role', 'dokter')->orderBy('nama')->get();

        return Pdf::loadView('exports.dokter', compact('dokters'))
            ->setPaper('a4', 'landscape')
            ->download('data-dokter.pdf');
    }

    public function dokterExcel(): Response
    {
        $dokters = User::with('poli')->where('role', 'dokter')->orderBy('nama')->get();
        $rows = $dokters->map(fn (User $dokter) => [
            $dokter->nama,
            $dokter->email,
            $dokter->no_ktp ?: '-',
            $dokter->no_hp ?: '-',
            $dokter->poli?->nama_poli ?: '-',
        ])->all();

        return $this->excelResponse('data-dokter.xls', 'Data Dokter', ['Nama', 'Email', 'No. KTP', 'No. HP', 'Poli'], $rows);
    }

    public function pasienPdf()
    {
        $pasiens = User::where('role', 'pasien')->orderBy('nama')->get();

        return Pdf::loadView('exports.pasien', compact('pasiens'))
            ->setPaper('a4', 'landscape')
            ->download('data-pasien.pdf');
    }

    public function pasienExcel(): Response
    {
        $pasiens = User::where('role', 'pasien')->orderBy('nama')->get();
        $rows = $pasiens->map(fn (User $pasien) => [
            $pasien->no_rm ?: '-',
            $pasien->nama,
            $pasien->no_ktp ?: '-',
            $pasien->no_hp ?: '-',
            $pasien->email,
            $pasien->alamat ?: '-',
        ])->all();

        return $this->excelResponse('data-pasien.xls', 'Data Pasien', ['No. Rekam Medis', 'Nama', 'No. KTP', 'No. HP', 'Email', 'Alamat'], $rows);
    }

    public function obatPdf()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        return Pdf::loadView('exports.obat', compact('obats'))
            ->setPaper('a4', 'portrait')
            ->download('data-obat.pdf');
    }

    public function obatExcel(): Response
    {
        $obats = Obat::orderBy('nama_obat')->get();
        $rows = $obats->map(fn (Obat $obat) => [
            $obat->id,
            $obat->nama_obat,
            $obat->kemasan ?: '-',
            $obat->harga,
        ])->all();

        return $this->excelResponse('data-obat.xls', 'Data Obat', ['ID', 'Nama Obat', 'Kemasan', 'Harga'], $rows);
    }

    private function excelResponse(string $filename, string $title, array $headers, array $rows): Response
    {
        $xml = '<?xml version="1.0"?>'
            . '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" '
            . 'xmlns:o="urn:schemas-microsoft-com:office:office" '
            . 'xmlns:x="urn:schemas-microsoft-com:office:excel" '
            . 'xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            . '<Worksheet ss:Name="Data"><Table>';

        $xml .= '<Row><Cell ss:MergeAcross="' . max(count($headers) - 1, 0) . '"><Data ss:Type="String">'
            . e($title) . '</Data></Cell></Row>';
        $xml .= '<Row>' . collect($headers)->map(fn ($header) => '<Cell><Data ss:Type="String">' . e($header) . '</Data></Cell>')->implode('') . '</Row>';

        foreach ($rows as $row) {
            $xml .= '<Row>' . collect($row)->map(function ($value) {
                $type = is_numeric($value) && ! str_contains((string) $value, '-') ? 'Number' : 'String';
                return '<Cell><Data ss:Type="' . $type . '">' . e($value) . '</Data></Cell>';
            })->implode('') . '</Row>';
        }

        $xml .= '</Table></Worksheet></Workbook>';

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
