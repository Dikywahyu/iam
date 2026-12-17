<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\GajiKaryawanPeriode;
use Illuminate\Support\Facades\Validator;
use App\Models\Kepegawaian\Karyawan;
use App\Models\Kepegawaian\KomponenGaji;
use Illuminate\Support\Facades\DB;

class GajiKaryawanPeriodeController extends Controller
{
    public function index()
    {
        return view('kepegawaian.gaji_karyawan_periode.index');
    }

    public function getData(Request $request)
    {
        $query = GajiKaryawanPeriode::with(['periodeGaji', 'karyawan', 'komponenGaji']);
    
        // Filter berdasarkan Periode Gaji jika dipilih
        if ($request->has('periode_gaji_id') && !empty($request->periode_gaji_id)) {
            $query->where('periode_gaji_id', $request->periode_gaji_id);
        }
    
        // Filter berdasarkan Karyawan jika dipilih
        if ($request->has('karyawan_id') && !empty($request->karyawan_id)) {
            $query->where('karyawan_id', $request->karyawan_id);
        }
    
        $data = $query->latest()->get();
    
        return response()->json(['status' => 'success', 'data' => $data]);
    }
    
    /**
     * Fitur: Copy Data Input dari Periode Sumber ke Periode Target
     */
    public function copyPeriode(Request $request)
    {
        $request->validate([
            'periode_sumber_id' => 'required|exists:periode_gaji,id',
            'periode_target_id' => 'required|exists:periode_gaji,id|different:periode_sumber_id',
        ]);
    
        $sumberId = $request->periode_sumber_id;
        $targetId = $request->periode_target_id;
    
        $dataSumber = GajiKaryawanPeriode::where('periode_gaji_id', $sumberId)->get();
    
        if ($dataSumber->isEmpty()) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Tidak ada data komponen pada periode sumber yang dipilih.'
            ], 422);
        }
    
        DB::beginTransaction();
        try {
            $count = 0;
            foreach ($dataSumber as $item) {
                // Gunakan updateOrCreate agar jika sudah ada di target, nilainya ter-update (ditimpa)
                GajiKaryawanPeriode::updateOrCreate(
                    [
                        'periode_gaji_id'  => $targetId,
                        'karyawan_id'      => $item->karyawan_id,
                        'komponen_gaji_id' => $item->komponen_gaji_id,
                    ],
                    [
                        'nilai_variabel'   => $item->nilai_variabel,
                    ]
                );
                $count++;
            }
    
            DB::commit();
            return response()->json([
                'status' => 'success', 
                'message' => "Berhasil menyalin {$count} data komponen dari periode sebelumnya!"
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error', 
                'message' => 'Gagal menyalin data: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Fitur: Import Data via Excel
     * Format Kolom Excel yang diharapkan: [user_id / NIPY, kode_komponen, nilai_variabel]
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'periode_gaji_id' => 'required|exists:periode_gaji,id',
            'file_excel'      => 'required|mimes:xlsx,csv,txt|max:2048',
        ]);
    
        $periodeId = $request->periode_gaji_id;
        $file = $request->file('file_excel');
        $ext = strtolower($file->getClientOriginalExtension());
    
        try {
            $path = $file->getRealPath();
            $rawRows = ($ext === 'xlsx') ? $this->parseXlsxNative($path) : $this->parseCsvNative($path);
    
            $dataRows = [];
            foreach ($rawRows as $index => $row) {
                if ($index === 0) continue; // Lewati header
                if (count($row) < 4 || empty(trim((string)($row[1] ?? '')))) continue;
    
                $idUser = preg_replace('/^\xEF\xBB\xBF/', '', trim((string)$row[1]));
    
                $dataRows[] = [
                    'id_user' => $idUser,
                    'kode'    => trim((string)($row[3] ?? '')), // Kolom ke-3: Kode Komponen
                    'nilai'   => trim((string)($row[4] ?? 0)),  // Kolom ke-4: Nilai Variabel
                ];
            }
    
            if (empty($dataRows)) {
                return response()->json(['status' => 'error', 'message' => 'File kosong atau format tidak valid.'], 422);
            }
    
            DB::beginTransaction();
            $importedCount = 0;
    
            foreach ($dataRows as $row) {
                if (empty($row['id_user']) || empty($row['kode'])) continue;
    
                $karyawan = Karyawan::where('id_user', $row['id_user'])->first();
                $komponen = KomponenGaji::where('kode', $row['kode'])->first();
    
                if ($karyawan && $komponen) {
                    GajiKaryawanPeriode::updateOrCreate(
                        [
                            'periode_gaji_id'  => $periodeId,
                            'karyawan_id'      => $karyawan->id,
                            'komponen_gaji_id' => $komponen->id,
                        ],
                        [
                            'nilai_variabel'   => is_numeric($row['nilai']) ? $row['nilai'] : 0,
                        ]
                    );
                    $importedCount++;
                }
            }
    
            DB::commit();
            return response()->json([
                'status'  => 'success',
                'message' => "Berhasil mengimpor {$importedCount} baris data komponen gaji!"
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memproses file: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function parseCsvNative($path)
    {
        $rows = [];
        if (($handle = fopen($path, 'r')) !== FALSE) {
            $firstLine = fgets($handle);
            $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';
            rewind($handle);
    
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                $rows[] = $row;
            }
            fclose($handle);
        }
        return $rows;
    }
    
    private function parseXlsxNative($path)
    {
        $rows = [];
        $zip = new \ZipArchive();
        if ($zip->open($path) === TRUE) {
            $sharedStrings = [];
            if (($xmlStrings = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
                $sst = simplexml_load_string($xmlStrings);
                foreach ($sst->si as $si) {
                    $text = '';
                    if (isset($si->t)) {
                        $text = (string)$si->t;
                    } elseif (isset($si->r)) {
                        foreach ($si->r as $r) $text .= (string)$r->t;
                    }
                    $sharedStrings[] = $text;
                }
            }
    
            if (($xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml')) !== false) {
                $sheet = simplexml_load_string($xmlSheet);
                foreach ($sheet->sheetData->row as $row) {
                    $rowData = [];
                    foreach ($row->c as $c) {
                        $colLetters = preg_replace('/[0-9]/', '', (string)$c['r']);
                        $colIndex = 0;
                        for ($i = 0; $i < strlen($colLetters); $i++) {
                            $colIndex = $colIndex * 26 + (ord($colLetters[$i]) - 64);
                        }
                        $colIndex--; // 0-based index
    
                        $val = (string)$c->v;
                        if ((string)$c['t'] === 's') {
                            $val = $sharedStrings[(int)$val] ?? '';
                        } elseif ((string)$c['t'] === 'inlineStr') {
                            $val = (string)$c->is->t;
                        }
                        $rowData[$colIndex] = $val;
                    }
                    $rows[] = $rowData;
                }
            }
            $zip->close();
        }
        return $rows;
    }

    public function storeOrUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'periode_gaji_id'  => 'required|exists:periode_gaji,id',
            'karyawan_id'      => 'required|exists:karyawan,id',
            'komponen_gaji_id' => 'required|exists:komponen_gaji,id',
            'nilai_variabel'   => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Validasi gagal.', 'errors' => $validator->errors()], 422);
        }

        $inputGaji = GajiKaryawanPeriode::updateOrCreate(
            [
                'periode_gaji_id'  => $request->periode_gaji_id,
                'karyawan_id'      => $request->karyawan_id,
                'komponen_gaji_id' => $request->komponen_gaji_id,
            ],
            [
                'nilai_variabel'   => $request->nilai_variabel,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Input variabel komponen berhasil disimpan!', 'data' => $inputGaji]);
    }

    public function destroy($id)
    {
        $input = GajiKaryawanPeriode::find($id);
        if (!$input) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
        }

        $input->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus!']);
    }

    /**
     * Hapus massal seluruh input komponen gaji karyawan berdasarkan periode tertentu.
     */
    public function destroyByPeriode(Request $request)
    {
        $validated = $request->validate([
            'periode_gaji_id' => 'required|integer|exists:periode_gaji,id',
        ], [
            'periode_gaji_id.required' => 'Pilih periode gaji yang akan dihapus.',
        ]);

        $deleted = GajiKaryawanPeriode::where('periode_gaji_id', $validated['periode_gaji_id'])->delete();

        return response()->json([
            'status'  => 'success',
            'message' => "Berhasil menghapus {$deleted} data input komponen gaji pada periode terpilih.",
            'deleted' => $deleted,
        ]);
    }
}