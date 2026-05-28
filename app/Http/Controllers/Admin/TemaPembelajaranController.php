<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Models\TemaPembelajaran;
use App\Models\TujuanPembelajaran;
use App\Models\ElemenPembelajaran;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TemaPembelajaranController extends Controller
{
    public function index($tahun_ajaran_id)
    {
        $year = TahunAjaran::with(['temas' => function($q) {
            $q->with(['tujuans' => function($sq) {
                $sq->with(['elemen', 'kelas']);
            }]);
        }])->findOrFail($tahun_ajaran_id);

        $elements = ElemenPembelajaran::all();
        $classes = \App\Models\Kelas::where('tahun_ajaran_id', $tahun_ajaran_id)->get();

        return Inertia::render('Admin/TahunAjaran/KelolaTujuan', [
            'year' => $year,
            'elements' => $elements,
            'classes' => $classes
        ]);
    }

    public function indexElemen()
    {
        return Inertia::render('Admin/TahunAjaran/KelolaElemen', [
            'elements' => ElemenPembelajaran::all()
        ]);
    }

    public function storeElemen(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:elemen_pembelajaran,nama',
        ]);

        ElemenPembelajaran::create($validated);

        return back()->with('success', 'Elemen Kurikulum berhasil ditambahkan.');
    }

    public function updateElemen(Request $request, $id)
    {
        $elemen = ElemenPembelajaran::findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:elemen_pembelajaran,nama,' . $id,
        ]);

        $elemen->update($validated);

        return back()->with('success', 'Elemen Kurikulum berhasil diperbarui.');
    }

    public function destroyElemen($id)
    {
        $elemen = ElemenPembelajaran::findOrFail($id);
        
        // Prevent deletion if in use
        if ($elemen->tujuans()->count() > 0) {
            return back()->with('error', 'Gagal: Elemen ini masih digunakan oleh beberapa tujuan pembelajaran.');
        }

        $elemen->delete();

        return back()->with('success', 'Elemen Kurikulum berhasil dihapus.');
    }

    public function createTema($tahun_ajaran_id)
    {
        $year = TahunAjaran::with(['temas' => function($q) {
            $q->withCount('tujuans');
        }])->findOrFail($tahun_ajaran_id);
        
        return Inertia::render('Admin/TahunAjaran/KelolaTema', [
            'year' => $year
        ]);
    }

    public function storeTema(Request $request, $tahun_ajaran_id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|in:Intrakurikuler,Kokurikuler',
            'semester' => 'required|string',
        ]);

        $tema = TemaPembelajaran::create([
            'tahun_ajaran_id' => $tahun_ajaran_id,
            'nama' => $validated['nama'],
            'jenis' => $validated['jenis'],
            'semester' => $validated['semester'],
        ]);

        return redirect()->back()->with('success', 'Tema Pembelajaran berhasil ditambahkan.');
    }

    public function updateTema(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|in:Intrakurikuler,Kokurikuler',
            'semester' => 'required|string',
        ]);

        $tema = TemaPembelajaran::findOrFail($id);
        $tema->update($validated);

        return redirect()->back()->with('success', 'Tema Pembelajaran berhasil diperbarui.');
    }

    public function destroyTema($id)
    {
        $tema = TemaPembelajaran::findOrFail($id);
        $tema->delete();
        return back()->with('success', 'Tema Pembelajaran berhasil dihapus.');
    }

    public function storeTujuan(Request $request, $tema_id)
    {
        $validated = $request->validate([
            'elemen_id' => 'required|exists:elemen_pembelajaran,id',
            'kelas_id' => 'nullable|exists:kelas,id',
            'deskripsi' => 'required|string',
        ]);

        // Support adding multiple objectives via newlines
        $descriptions = array_filter(explode("\n", str_replace("\r", "", $validated['deskripsi'])));

        foreach ($descriptions as $desc) {
            TujuanPembelajaran::create([
                'tema_pembelajaran_id' => $tema_id,
                'elemen_id' => $validated['elemen_id'],
                'kelas_id' => $validated['kelas_id'],
                'deskripsi' => trim($desc),
            ]);
        }

        return back()->with('success', count($descriptions) . ' Tujuan Pembelajaran berhasil ditambahkan.');
    }

    public function updateTujuan(Request $request, $id)
    {
        $tujuan = TujuanPembelajaran::findOrFail($id);
        
        $validated = $request->validate([
            'elemen_id' => 'required|exists:elemen_pembelajaran,id',
            'kelas_id' => 'nullable|exists:kelas,id',
            'deskripsi' => 'required|string',
        ]);

        $tujuan->update($validated);

        return back()->with('success', 'Tujuan Pembelajaran berhasil diperbarui.');
    }

    public function destroyTujuan($id)
    {
        $tujuan = TujuanPembelajaran::findOrFail($id);
        $tujuan->delete();
        return back()->with('success', 'Tujuan Pembelajaran berhasil dihapus.');
    }

    public function templateTujuan($id)
    {
        $tema = TemaPembelajaran::findOrFail($id);
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $elements = ElemenPembelajaran::all();
        
        if ($elements->isEmpty()) {
            $elementNames = [
                'Capaian Agama dan Budi Pekerti',
                'Capaian Jati Diri',
                'Capaian Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni'
            ];
        } else {
            $elementNames = $elements->pluck('nama')->toArray();
        }

        $colIndex = 1; // 1-based index for A
        $colors = ['FFFDBA74', 'FFFDE047', 'FF86EFAC', 'FF93C5FD', 'FFD8B4FE']; // Orange, Yellow, Green, Blue, Purple
        
        foreach ($elementNames as $idx => $elName) {
            $col1 = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex); // A
            $col2 = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1); // B
            
            // Merge Header Row 1
            $sheet->mergeCells("{$col1}1:{$col2}1");
            $sheet->setCellValue("{$col1}1", $elName);
            
            // Set No & Tujuan in Row 2
            $sheet->setCellValue("{$col1}2", 'No');
            $sheet->setCellValue("{$col2}2", 'Tujuan Pembelajaran');
            
            // Styling Row 1
            $sheet->getStyle("{$col1}1:{$col2}1")->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
            ]);
            
            // Styling Row 2
            $bgColor = $colors[$idx % count($colors)];
            $sheet->getStyle("{$col1}2:{$col2}2")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 
                    'startColor' => ['argb' => $bgColor]
                ],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
            ]);

            $sheet->getColumnDimension($col1)->setWidth(5);
            $sheet->getColumnDimension($col2)->setWidth(60);
            
            // Add spacer column if not last
            if ($idx < count($elementNames) - 1) {
                $colSpacer = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 2); // C
                $sheet->getColumnDimension($colSpacer)->setWidth(3);
                $colIndex += 3;
            } else {
                $colIndex += 2;
            }
        }
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'Template_Tujuan_Pembelajaran_' . str_replace(' ', '_', $tema->nama) . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    public function importTujuan(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048'
        ]);

        $tema = TemaPembelajaran::findOrFail($id);
        
        $file = $request->file('file');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        
        if (count($rows) < 2) {
            return back()->with('error', 'File template kosong atau format tidak sesuai.');
        }

        // Row 1 berisi Elemen Pembelajaran
        $headerRow = $rows[0];
        $elementCols = [];
        
        foreach ($headerRow as $colIndex => $cellValue) {
            $namaElemen = trim($cellValue ?? '');
            if (!empty($namaElemen)) {
                $elemen = ElemenPembelajaran::whereRaw('LOWER(nama) = ?', [strtolower($namaElemen)])->first();
                if (!$elemen) {
                    $elemen = ElemenPembelajaran::create(['nama' => $namaElemen]);
                }
                // Tujuan Pembelajaran ada di kolom sebelah kanannya (colIndex + 1)
                $elementCols[] = [
                    'elemen_id' => $elemen->id,
                    'desc_col' => $colIndex + 1
                ];
            }
        }

        if (empty($elementCols)) {
            return back()->with('error', 'Tidak ditemukan header elemen pembelajaran pada baris pertama.');
        }

        // Row 2 adalah "No" dan "Tujuan Pembelajaran"
        // Data mulai dari Row 3 (index 2)
        $count = 0;
        for ($i = 2; $i < count($rows); $i++) {
            $row = $rows[$i];
            
            foreach ($elementCols as $elCol) {
                // Pastikan kolom deskripsi ada di row ini
                if (!isset($row[$elCol['desc_col']])) {
                    continue;
                }

                $deskripsi = trim($row[$elCol['desc_col']]);
                
                if (!empty($deskripsi)) {
                    TujuanPembelajaran::create([
                        'tema_pembelajaran_id' => $tema->id,
                        'elemen_id' => $elCol['elemen_id'],
                        'deskripsi' => $deskripsi,
                        'kelas_id' => null,
                    ]);
                    $count++;
                }
            }
        }
        
        return back()->with('success', $count . ' Tujuan Pembelajaran berhasil diimpor dari Excel.');
    }

    public function templateNarasi($id)
    {
        $tema = TemaPembelajaran::findOrFail($id);
        
        $tujuans = TujuanPembelajaran::where('tema_pembelajaran_id', $tema->id)
            ->with(['elemen', 'narasis'])
            ->get();
            
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set Header
        $headers = [
            'ID',
            'Elemen',
            'Tujuan Pembelajaran',
            'BB (Skala 1)',
            'MB (Skala 2)',
            'BSH (Skala 3)',
            'BSB (Skala 4)',
            'Menonjol/★ (Skala 5)'
        ];
        
        foreach ($headers as $colIdx => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue("{$colLetter}1", $header);
        }
        
        // Style Header
        $sheet->getStyle("A1:H1")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF86EFAC'] // Green background
            ],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ]);
        
        $rowIdx = 2;
        foreach ($tujuans as $tujuan) {
            $sheet->setCellValue("A{$rowIdx}", $tujuan->id);
            $sheet->setCellValue("B{$rowIdx}", $tujuan->elemen?->nama ?? '-');
            $sheet->setCellValue("C{$rowIdx}", $tujuan->deskripsi);
            
            // Map existing narratives
            $narasis = $tujuan->narasis->keyBy('nilai');
            $sheet->setCellValue("D{$rowIdx}", $narasis[1]->narasi ?? '');
            $sheet->setCellValue("E{$rowIdx}", $narasis[2]->narasi ?? '');
            $sheet->setCellValue("F{$rowIdx}", $narasis[3]->narasi ?? '');
            $sheet->setCellValue("G{$rowIdx}", $narasis[4]->narasi ?? '');
            $sheet->setCellValue("H{$rowIdx}", $narasis[5]->narasi ?? '');
            
            $rowIdx++;
        }
        
        // Adjust column widths
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(50);
        $sheet->getColumnDimension('D')->setWidth(40);
        $sheet->getColumnDimension('E')->setWidth(40);
        $sheet->getColumnDimension('F')->setWidth(40);
        $sheet->getColumnDimension('G')->setWidth(40);
        $sheet->getColumnDimension('H')->setWidth(40);
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'Template_Narasi_Penilaian_' . str_replace(' ', '_', $tema->nama) . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    public function importNarasi(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048'
        ]);

        $tema = TemaPembelajaran::findOrFail($id);
        
        $file = $request->file('file');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        
        if (count($rows) < 2) {
            return back()->with('error', 'File template kosong atau format tidak sesuai.');
        }

        $count = 0;
        // Data starts from index 1 (Row 2)
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $tujuanId = trim($row[0] ?? '');
            
            if (empty($tujuanId)) {
                continue;
            }
            
            // Verify that this Tujuan Pembelajaran exists and belongs to this Tema/Curriculum
            $tujuan = TujuanPembelajaran::where('id', $tujuanId)
                ->where('tema_pembelajaran_id', $tema->id)
                ->first();
                
            if (!$tujuan) {
                continue;
            }
            
            // Map the scales (BB, MB, BSH, BSB, Menonjol) which are columns 4 to 8 (index 3 to 7)
            for ($scale = 1; $scale <= 5; $scale++) {
                $colIndex = $scale + 2; // index 3 corresponds to scale 1 (BB)
                $narasiText = trim($row[$colIndex] ?? '');
                
                if (!empty($narasiText)) {
                    \App\Models\NarasiPenilaian::updateOrCreate([
                        'tujuan_pembelajaran_id' => $tujuan->id,
                        'nilai' => $scale,
                    ], [
                        'narasi' => $narasiText
                    ]);
                }
            }
            $count++;
        }
        
        return back()->with('success', 'Berhasil memperbarui template narasi penilaian untuk ' . $count . ' Tujuan Pembelajaran.');
    }
}


