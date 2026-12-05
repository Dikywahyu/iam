<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak SOTK - {{ $unitKerja->nama_unit }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            background: #e9edf2;
            font-family: "Times New Roman", Times, Georgia, serif;
            color: #111;
            font-size: 11.5pt;
            line-height: 1.4;
        }

        /* Toolbar Kontrol (Tidak Ikut Tercetak) */
        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #1e293b;
            color: #fff;
            padding: 10px 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }
        .print-toolbar .field-group {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .print-toolbar label {
            font-size: 10px;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .print-toolbar input,
        .print-toolbar select {
            background: #0f172a;
            color: #fff;
            border: 1px solid #475569;
            border-radius: 4px;
            padding: 4px 8px;
            font-size: 12px;
        }
        .print-toolbar .btn-print {
            margin-left: auto;
            background: #2563eb;
            color: #fff;
            border: 0;
            border-radius: 5px;
            padding: 8px 16px;
            font-weight: 600;
            cursor: pointer;
        }
        .print-toolbar .btn-print:hover {
            background: #1d4ed8;
        }
        .print-toolbar .btn-back {
            background: #475569;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            padding: 8px 12px;
            font-weight: 600;
        }

        /* Kanvas Halaman A4 */
        .halaman {
            width: 210mm;
            min-height: 297mm;
            margin: 18px auto 30px;
            background: #fff;
            padding: 15mm 16mm 18mm;
            box-shadow: 0 3px 16px rgba(0, 0, 0, 0.16);
        }

        .kop-dokumen {
            text-align: center;
            margin-bottom: 14px;
        }
        .kop-dokumen img.logo-sotk {
            width: 82px;
            height: 82px;
            object-fit: contain;
            display: block;
            margin: 0 auto 8px;
        }
        .kop-judul {
            font-size: 12.5pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.35;
        }

        .identitas-pimpinan {
            margin: 12px 0 8px;
            font-size: 11.5pt;
        }
        .identitas-pimpinan .baris-jabatan {
            font-weight: bold;
        }
        .identitas-pimpinan .nama-pejabat {
            padding-left: 18px;
            font-weight: bold;
        }
        .subjudul-sotk {
            text-align: center;
            font-weight: bold;
            margin: 10px 0 8px;
            font-size: 11.5pt;
        }

        table.sotk-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 10.8pt;
        }
        table.sotk-table th,
        table.sotk-table td {
            border: 1px solid #000;
            padding: 5px 8px;
            vertical-align: top;
        }
        table.sotk-table .col-no {
            width: 14%;
            text-align: center;
        }
        table.sotk-table .col-uraian {
            width: 62%;
            text-align: left;
        }
        table.sotk-table .col-hub {
            width: 24%;
            text-align: center;
        }
        table.sotk-table .bg-section {
            background: #f3f4f6;
            font-weight: bold;
        }
        table.sotk-table tr {
            page-break-inside: avoid;
        }

        .judul-tabel-kinerja {
            text-align: center;
            font-weight: bold;
            margin: 16px 0 6px;
            font-size: 11pt;
        }
        table.kinerja-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10.5pt;
        }
        table.kinerja-table th,
        table.kinerja-table td {
            border: 1px solid #000;
            padding: 5px 7px;
            vertical-align: top;
        }
        table.kinerja-table th {
            text-align: center;
            font-weight: bold;
            background: #f3f4f6;
        }
        table.kinerja-table tr {
            page-break-inside: avoid;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }

        @page {
            size: A4 portrait;
            margin: 13mm 14mm;
        }
        @media print {
            body {
                background: #fff;
            }
            .no-print {
                display: none !important;
            }
            .halaman {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            table.sotk-table .bg-section,
            table.kinerja-table th {
                background: #f3f4f6 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    @php
        $pejabatDefault = $unitKerja->penanggungJawab->pluck('name')->implode(' / ') ?: '-';
        $subjudulDefault = $unitKerja->level_type ?: 'Pimpinan / Kepala Satuan Kerja';
        $tahunSotkDefault = $tahunPk . '-' . ($tahunPk + 1);
    @endphp

    {{-- Toolbar Pengaturan Cepat Sebelum Cetak --}}
    <div class="print-toolbar no-print">
        <a href="{{ route('kepegawaian.unit_kerja.index') }}" class="btn-back">&larr; Kembali</a>

        <div class="field-group">
            <label>Nama Institusi</label>
            <input type="text" id="ctrl-institusi" value="UNIVERSITAS SINGHASARI INDONESIA (UNSI)" style="width: 245px;">
        </div>
        <div class="field-group">
            <label>Periode SOTK</label>
            <input type="text" id="ctrl-periode" value="{{ $tahunSotkDefault }}" style="width: 100px;">
        </div>
        <div class="field-group">
            <label>Peran / Subjudul Unit</label>
            <input type="text" id="ctrl-subjudul" value="{{ $subjudulDefault }}" style="width: 190px;">
        </div>
        <div class="field-group">
            <label>Nama Pimpinan / PJ</label>
            <input type="text" id="ctrl-pejabat" value="{{ $pejabatDefault }}" style="width: 185px;">
        </div>
        <div class="field-group">
            <label>Tahun PK (1.1)</label>
            <select id="ctrl-tahun-pk">
                @php
                    $yearOptions = collect(range(date('Y') - 2, date('Y') + 3))->merge($availableYears)->unique()->sort();
                @endphp
                @foreach($yearOptions as $yr)
                    <option value="{{ $yr }}" {{ (int)$yr === (int)$tahunPk ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
        </div>
        <div class="field-group">
            <label>Tahun Penetapan (1.2)</label>
            <select id="ctrl-tahun-penetapan">
                @foreach($yearOptions as $yr)
                    <option value="{{ $yr }}" {{ (int)$yr === (int)$tahunPenetapan ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
        </div>
        <div class="field-group">
            <label>Ganti Logo (Opsional)</label>
            <input type="file" id="ctrl-logo-file" accept="image/*" style="width: 165px;">
        </div>

        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="halaman">
        {{-- Kop Logo & Judul --}}
        <div class="kop-dokumen">
            <img id="preview-logo"
                 src="{{ asset('logo.png') }}"
                 onerror="this.src='https://cwcu.ac.id/theme/assets/img/logo2.png'"
                 alt="Logo Institusi"
                 class="logo-sotk">
            <div class="kop-judul">
                STRUKTUR ORGANISASI DAN TATA KELOLA<br>
                <span id="view-institusi">UNIVERSITAS SINGHASARI INDONESIA (UNSI)</span> TAHUN <span id="view-periode">{{ $tahunSotkDefault }}</span>
            </div>
        </div>

        {{-- Identitas Unit & Pejabat --}}
        <div class="identitas-pimpinan">
            <div class="baris-jabatan">
                {{ strtoupper($unitKerja->nama_unit) }} : <span id="view-subjudul">{{ $subjudulDefault }}</span>
            </div>
            <div class="nama-pejabat" id="view-pejabat">{{ $pejabatDefault }}</div>
        </div>

        <div class="subjudul-sotk">
            SOTK Kelembagaan <span id="view-institusi-sub">Universitas Singhasari Indonesia (UNSI)</span>
        </div>

        {{-- Tabel Utama SOTK --}}
        <table class="sotk-table">
            <tbody>
                {{-- Header Kode & Nama Unit --}}
                <tr class="bg-section">
                    <td class="col-no">
                        Kode<br>
                        {{ $unitKerja->kode_unit ?: '-' }}
                    </td>
                    <td colspan="2" class="text-center" style="vertical-align: middle;">
                        {{ $unitKerja->nama_unit }}
                    </td>
                </tr>

                {{-- Deskripsi & Hubungan Kerja --}}
                <tr>
                    <td class="col-no"></td>
                    <td class="col-uraian">
                        {!! nl2br(e($unitKerja->deskripsi ?: '-')) !!}
                    </td>
                    <td class="col-hub fw-bold" style="vertical-align: middle;">
                        Hubungan Kerja
                    </td>
                </tr>

                {{-- Azas dan Peraturan --}}
                <tr>
                    <td class="col-no"></td>
                    <td class="col-uraian">
                        <strong>Azas dan Peraturan:</strong><br>
                        {!! nl2br(e($unitKerja->azas_peraturan ?: '-')) !!}
                    </td>
                    <td class="col-hub" style="vertical-align: middle;">
                        {!! nl2br(e($unitKerja->hubungan_kerja ?: '-')) !!}
                    </td>
                </tr>

                {{-- Tugas --}}
                <tr>
                    <td class="col-no"></td>
                    <td class="col-uraian">
                        <strong>Tugas :</strong><br>
                        {!! nl2br(e($unitKerja->tugas ?: '-')) !!}
                    </td>
                    <td class="col-hub"></td>
                </tr>

                {{-- Bagian Fungsi --}}
                <tr class="bg-section">
                    <td class="col-no">No</td>
                    <td class="col-uraian">Fungsi :</td>
                    <td class="col-hub">Hubungan Kerja</td>
                </tr>
                @forelse($fungsiRows as $row)
                    <tr>
                        <td class="col-no">{{ $loop->iteration }}</td>
                        <td class="col-uraian">{!! nl2br(e($row['uraian'])) !!}</td>
                        <td class="col-hub">{{ $row['hubungan_kerja'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="col-no">-</td>
                        <td class="col-uraian">Belum ada data fungsi.</td>
                        <td class="col-hub">-</td>
                    </tr>
                @endforelse

                {{-- Bagian Wewenang --}}
                <tr class="bg-section">
                    <td class="col-no">
                        Kode<br>
                        {{ $unitKerja->kode_unit ?: '-' }}
                    </td>
                    <td colspan="2" class="text-center" style="vertical-align: middle;">
                        {{ $unitKerja->nama_unit }}
                    </td>
                </tr>
                <tr class="bg-section">
                    <td class="col-no">No</td>
                    <td class="col-uraian">Wewenang :</td>
                    <td class="col-hub">Hubungan Kerja</td>
                </tr>
                @forelse($wewenangRows as $row)
                    <tr>
                        <td class="col-no">{{ $loop->iteration }}</td>
                        <td class="col-uraian">{!! nl2br(e($row['uraian'])) !!}</td>
                        <td class="col-hub">{{ $row['hubungan_kerja'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="col-no">-</td>
                        <td class="col-uraian">Belum ada data wewenang.</td>
                        <td class="col-hub">-</td>
                    </tr>
                @endforelse

                {{-- Bagian Tanggung Jawab --}}
                <tr class="bg-section">
                    <td class="col-no">No</td>
                    <td class="col-uraian">Tanggung Jawab:</td>
                    <td class="col-hub">Hubungan Kerja</td>
                </tr>
                @forelse($tanggungJawabRows as $row)
                    <tr>
                        <td class="col-no">{{ $loop->iteration }}</td>
                        <td class="col-uraian">{!! nl2br(e($row['uraian'])) !!}</td>
                        <td class="col-hub">{{ $row['hubungan_kerja'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="col-no">-</td>
                        <td class="col-uraian">Belum ada data tanggung jawab.</td>
                        <td class="col-hub">-</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Tabel 1.1: Perjanjian Kinerja --}}
        <div class="judul-tabel-kinerja">
            Tabel 1.1: Perjanjian Kinerja <span id="view-institusi-pk">UNSI</span> tahun {{ $tahunPk }}
        </div>
        <table class="kinerja-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 6%; vertical-align: middle;">No</th>
                    <th colspan="4">Target Kinerja</th>
                </tr>
                <tr>
                    <th style="width: 34%;">Sasaran Kegiatan</th>
                    <th style="width: 34%;">Indikator Kinerja Kegiatan</th>
                    <th style="width: 13%;">Satuan</th>
                    <th style="width: 13%;">Target</th>
                </tr>
            </thead>
            <tbody>
                @forelse($perjanjianKinerja as $target)
                    @php
                        $sasaran = $target->rectorProgram?->strategicPillar?->parent?->title
                            ?? $target->rectorProgram?->title
                            ?? '-';
                        $indikator = $target->rectorProgram?->strategicPillar?->title
                            ?? $target->rectorProgram?->title
                            ?? '-';
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $sasaran }}</td>
                        <td>{{ $indikator }}</td>
                        <td class="text-center">{{ $target->measurementUnit?->name ?? '-' }}</td>
                        <td class="text-center">{{ rtrim(rtrim(number_format((float)$target->target_annual, 2, ',', '.'), '0'), ',') }}</td>
                    </tr>
                @empty
                    @for($i = 1; $i <= 3; $i++)
                        <tr>
                            <td class="text-center" style="height: 24px;">{{ $i }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endfor
                @endforelse
            </tbody>
        </table>

        {{-- Tabel 1.2: Penetapan Kinerja --}}
        <div class="judul-tabel-kinerja">
            Tabel 1.2: Penetapan Kinerja <span id="view-institusi-penetapan">UNSI</span> tahun {{ $tahunPenetapan }}
        </div>
        <table class="kinerja-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 6%; vertical-align: middle;">No</th>
                    <th colspan="4">Target Kinerja</th>
                </tr>
                <tr>
                    <th style="width: 34%;">Sasaran Kegiatan</th>
                    <th style="width: 34%;">Indikator Kinerja Kegiatan</th>
                    <th style="width: 13%;">Satuan</th>
                    <th style="width: 13%;">Target</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penetapanKinerja as $target)
                    @php
                        $sasaran = $target->rectorProgram?->strategicPillar?->parent?->title
                            ?? $target->rectorProgram?->title
                            ?? '-';
                        $indikator = $target->rectorProgram?->strategicPillar?->title
                            ?? $target->rectorProgram?->title
                            ?? '-';
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $sasaran }}</td>
                        <td>{{ $indikator }}</td>
                        <td class="text-center">{{ $target->measurementUnit?->name ?? '-' }}</td>
                        <td class="text-center">{{ rtrim(rtrim(number_format((float)$target->target_annual, 2, ',', '.'), '0'), ',') }}</td>
                    </tr>
                @empty
                    @for($i = 1; $i <= 3; $i++)
                        <tr>
                            <td class="text-center" style="height: 24px;">{{ $i }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endfor
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        (function () {
            const institusiInput = document.getElementById('ctrl-institusi');
            const periodeInput = document.getElementById('ctrl-periode');
            const subjudulInput = document.getElementById('ctrl-subjudul');
            const pejabatInput = document.getElementById('ctrl-pejabat');
            const tahunPkSelect = document.getElementById('ctrl-tahun-pk');
            const tahunPenetapanSelect = document.getElementById('ctrl-tahun-penetapan');
            const logoFileInput = document.getElementById('ctrl-logo-file');

            function syncHeaderText() {
                const inst = institusiInput.value.trim() || 'UNIVERSITAS';
                document.getElementById('view-institusi').textContent = inst.toUpperCase();
                document.getElementById('view-institusi-sub').textContent = inst;
                document.getElementById('view-institusi-pk').textContent = inst;
                document.getElementById('view-institusi-penetapan').textContent = inst;
                document.getElementById('view-periode').textContent = periodeInput.value.trim();
                document.getElementById('view-subjudul').textContent = subjudulInput.value.trim();
                document.getElementById('view-pejabat').textContent = pejabatInput.value.trim();
            }

            [institusiInput, periodeInput, subjudulInput, pejabatInput].forEach(el => {
                el.addEventListener('input', syncHeaderText);
            });

            function reloadWithYears() {
                const url = new URL(window.location.href);
                url.searchParams.set('tahun_pk', tahunPkSelect.value);
                url.searchParams.set('tahun_penetapan', tahunPenetapanSelect.value);
                window.location.href = url.toString();
            }
            tahunPkSelect.addEventListener('change', reloadWithYears);
            tahunPenetapanSelect.addEventListener('change', reloadWithYears);

            logoFileInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function (evt) {
                    document.getElementById('preview-logo').src = evt.target.result;
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
</body>
</html>
