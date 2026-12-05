<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\UnitKerja;
use App\Models\Kepegawaian\UnitKerjaItem;
use App\Models\Kepegawaian\Karyawan;
use App\Models\User; // Sesuaikan dengan path model User Anda
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UnitKerjaController extends Controller
{
    /**
     * Menampilkan halaman utama manajemen unit kerja.
     */
    public function index()
    {
        return view('kepegawaian.unit_kerja.index');
    }

    /**
     * Mengambil data unit kerja beserta daftar penanggung jawabnya untuk DataTables (AJAX).
     */
    public function getData()
    {
        // Eager load relasi penanggungJawab dan butir fungsi/wewenang/tanggung jawab
        $unitKerja = UnitKerja::with(['penanggungJawab', 'items.relatedUnits'])->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $unitKerja
        ]);
    }

    /**
     * Menyimpan atau memperbarui data unit kerja dan penanggung jawabnya.
     */
    public function storeOrUpdate(Request $request)
    {
        $itemGroups = ['fungsi_items', 'wewenang_items', 'tanggung_jawab_items'];
        $rules = [
            'nama_unit'          => 'required|string|max:255',
            'kode_unit'          => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('unit_kerjas', 'kode_unit')->ignore($request->id),
            ],
            'deskripsi'          => 'nullable|string',
            'azas_peraturan'     => 'nullable|string',
            'tugas'              => 'nullable|string',
            'fungsi'             => 'nullable|string',
            'wewenang'           => 'nullable|string',
            'tanggung_jawab'     => 'nullable|string',
            'hubungan_kerja'     => 'nullable|string',
            'penanggung_jawab'   => 'nullable|array',
            'penanggung_jawab.*' => 'exists:users,id',
        ];

        foreach ($itemGroups as $group) {
            $rules[$group] = 'nullable|array';
            $rules["{$group}.*.uraian"] = 'nullable|string';
            $rules["{$group}.*.related_unit_ids"] = 'nullable|array';
            $rules["{$group}.*.related_unit_ids.*"] = 'exists:unit_kerjas,id';
            $rules["{$group}.*.hubungan_kerja_lainnya"] = 'nullable|string|max:255';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        $unitKerja = DB::transaction(function () use ($request) {
            $payload = [
                'nama_unit'      => $request->nama_unit,
                'kode_unit'      => $request->kode_unit,
                'deskripsi'      => $request->deskripsi,
                'azas_peraturan' => $request->azas_peraturan,
                'tugas'          => $request->tugas,
                'fungsi'         => $request->fungsi,
                'wewenang'       => $request->wewenang,
                'tanggung_jawab' => $request->tanggung_jawab,
                'hubungan_kerja' => $request->hubungan_kerja,
            ];

            $useStructured = $request->boolean('_structured_items');
            if ($useStructured) {
                $payload['fungsi'] = $this->summarizeItems($request->input('fungsi_items', []));
                $payload['wewenang'] = $this->summarizeItems($request->input('wewenang_items', []));
                $payload['tanggung_jawab'] = $this->summarizeItems($request->input('tanggung_jawab_items', []));
            }

            $unitKerja = UnitKerja::updateOrCreate(['id' => $request->id], $payload);

            // Sinkronisasi penanggung jawab (tabel pivot unit_kerja_penanggung_jawab)
            if ($request->has('penanggung_jawab')) {
                $unitKerja->penanggungJawab()->sync($request->penanggung_jawab);
            } else {
                $unitKerja->penanggungJawab()->detach();
            }

            if ($useStructured) {
                $this->syncCategoryItems($unitKerja, 'fungsi', $request->input('fungsi_items', []));
                $this->syncCategoryItems($unitKerja, 'wewenang', $request->input('wewenang_items', []));
                $this->syncCategoryItems($unitKerja, 'tanggung_jawab', $request->input('tanggung_jawab_items', []));
            }

            return $unitKerja;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Data unit kerja dan penanggung jawab berhasil disimpan!',
            'data' => $unitKerja->load(['penanggungJawab', 'items.relatedUnits'])
        ]);
    }

    private function summarizeItems(array $rows): ?string
    {
        $lines = collect($rows)
            ->map(fn ($row) => trim((string) ($row['uraian'] ?? '')))
            ->filter()
            ->values();

        return $lines->isNotEmpty() ? $lines->implode("\n") : null;
    }

    private function syncCategoryItems(UnitKerja $unitKerja, string $kategori, array $rows): void
    {
        $unitKerja->items()->where('kategori', $kategori)->delete();

        $order = 1;
        foreach ($rows as $row) {
            $uraian = trim((string) ($row['uraian'] ?? ''));
            if ($uraian === '') {
                continue;
            }

            $item = UnitKerjaItem::create([
                'unit_kerja_id'          => $unitKerja->id,
                'kategori'               => $kategori,
                'uraian'                 => $uraian,
                'hubungan_kerja_lainnya' => trim((string) ($row['hubungan_kerja_lainnya'] ?? '')) ?: null,
                'sort_order'             => $order++,
            ]);

            $relatedIds = array_filter((array) ($row['related_unit_ids'] ?? []));
            if (!empty($relatedIds)) {
                $item->relatedUnits()->sync($relatedIds);
            }
        }
    }

    /**
     * Menghapus data unit kerja via AJAX.
     */
    public function destroy($id)
    {
        $unitKerja = UnitKerja::find($id);

        if (!$unitKerja) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data unit kerja tidak ditemukan.'
            ], 404);
        }

        // Hapus relasi pivot terlebih dahulu, lalu hapus unit kerja
        $unitKerja->penanggungJawab()->detach();
        $unitKerja->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data unit kerja berhasil dihapus!'
        ]);
    }
    
    public function getKaryawanByUnit($unitId)
    {
        // Mengambil karyawan berdasarkan ID unit kerja yang terelasi
        $karyawan = Karyawan::where('unit_kerja_id', $unitId)->get();
    
        return response()->json([
            'success' => true,
            'data' => $karyawan
        ]);
    }

    /**
     * Mengambil daftar seluruh user (untuk pilihan penanggung jawab di form modal).
     */
    public function getUsersList()
    {
        $users = User::select('id', 'name', 'email')->get();

        return response()->json([
            'status' => 'success',
            'data' => $users
        ]);
    }
    
    /**
     * Mengambil daftar seluruh user (untuk pilihan penanggung jawab di form modal).
     */
    public function getUsers()
    {
        $users = User::select('id', 'name', 'email')->get();

        return response()->json([
            'status' => 'success',
            'data' => $users
        ]);
    }

    /**
     * Mengambil daftar seluruh unit kerja (untuk pilihan relasi hubungan kerja).
     */
    public function getUnitsList()
    {
        $units = UnitKerja::select('id', 'nama_unit', 'kode_unit')
            ->orderBy('nama_unit')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $units
        ]);
    }

    /**
     * Halaman cetak dokumen SOTK, Perjanjian Kinerja & Penetapan Kinerja Unit Kerja.
     */
    public function cetakSotk(Request $request, $id)
    {
        $unitKerja = UnitKerja::with([
            'penanggungJawab',
            'items.relatedUnits',
            'programTargets.rectorProgram.strategicPillar.parent',
            'programTargets.measurementUnit',
        ])->findOrFail($id);

        $fungsiRows = $this->resolveSotkRows($unitKerja, 'fungsi', $unitKerja->fungsi);
        $wewenangRows = $this->resolveSotkRows($unitKerja, 'wewenang', $unitKerja->wewenang);
        $tanggungJawabRows = $this->resolveSotkRows($unitKerja, 'tanggung_jawab', $unitKerja->tanggung_jawab);

        $availableYears = $unitKerja->programTargets
            ->pluck('fiscal_year')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $tahunPk = $request->filled('tahun_pk')
            ? (int) $request->input('tahun_pk')
            : (int) ($availableYears->first() ?? date('Y'));

        $tahunPenetapan = $request->filled('tahun_penetapan')
            ? (int) $request->input('tahun_penetapan')
            : $tahunPk;

        $perjanjianKinerja = $unitKerja->programTargets->where('fiscal_year', $tahunPk)->values();
        $penetapanKinerja = $unitKerja->programTargets->where('fiscal_year', $tahunPenetapan)->values();

        return view('kepegawaian.unit_kerja.cetak_sotk', compact(
            'unitKerja',
            'fungsiRows',
            'wewenangRows',
            'tanggungJawabRows',
            'availableYears',
            'tahunPk',
            'tahunPenetapan',
            'perjanjianKinerja',
            'penetapanKinerja'
        ));
    }

    private function resolveSotkRows(UnitKerja $unitKerja, string $kategori, ?string $fallbackText): array
    {
        $items = $unitKerja->items->where('kategori', $kategori)->values();
        if ($items->isNotEmpty()) {
            return $items->map(fn ($item) => [
                'uraian' => $item->uraian,
                'hubungan_kerja' => $item->hubungan_kerja_label,
            ])->all();
        }

        if (empty($fallbackText)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($fallbackText));
        return collect($lines)
            ->map(fn ($line) => trim($line))
            ->filter()
            ->map(fn ($line) => [
                'uraian' => $line,
                'hubungan_kerja' => $unitKerja->hubungan_kerja ?: '-',
            ])
            ->values()
            ->all();
    }
}