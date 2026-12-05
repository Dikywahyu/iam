<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slip Gaji - {{ trim(($slip->karyawan->first_name ?? '') . ' ' . ($slip->karyawan->last_name ?? '')) }} | {{ $slip->periodeGaji->nama ?? 'Periode' }}</title>
    <style>
        :root {
            --warna-utama: #1d4fa3;      /* warna teks kop utama */
            --warna-aksen: #f48634;      /* warna aksen oranye */
            --warna-teks: #222;
            --warna-nominal: #0f766e;    /* nominal gaji bersih */
            --warna-tabel-bg: #f3f3f3;
            --warna-tabel-border: #ddd;
            --font-kop: "Times New Roman", Georgia, serif;
            --font-isi: Arial, Helvetica, sans-serif;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #e9e9e9;
            font-family: var(--font-isi);
            color: var(--warna-teks);
            font-size: 14px;
        }

        .halaman {
            position: relative;
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            background: #fff;
            padding: 0 18mm 30mm;
            box-shadow: 0 2px 12px rgba(0,0,0,.2);
        }

        /* ---------- Garis Custom Atas (Desain Lekuk Miring) ---------- */
        .garis-atas-custom {
            position: absolute;
            top: 0; 
            left: 0; 
            right: 0;
            width: 100%;
            height: 18mm;
            z-index: 10;
        }

        /* ---------- Garis Bawah Biasa ---------- */
        .garis-bawah {
            position: absolute;
            left: 0; right: 0; bottom: 0;
            height: 14px;
            background: linear-gradient(90deg, var(--warna-utama) 0%, var(--warna-utama) 70%, #3b82f6 100%);
            border-top: 3px solid var(--warna-aksen);
        }

        /* ---------- Kop surat ---------- */
        .kop {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 65px 0 10px; /* Padding top diperbesar agar tidak tertutup banner biru */
            border-bottom: 3px solid var(--warna-utama);
        }
        .kop .logo { flex: 0 0 110px; }
        .kop .logo img { width: 110px; height: 110px; object-fit: contain; display: block; }
        .kop .teks { flex: 1; font-family: var(--font-kop); color: var(--warna-utama); line-height: 1.25; }
        .kop .baris-1 { font-size: 15px; font-weight: bold; text-transform: uppercase; }
        .kop .baris-2 { font-size: 20px; font-weight: bold; text-transform: uppercase; }
        .kop .alamat  { font-size: 13px; font-weight: bold; }
        .kop .kontak  { font-size: 12px; }
        .kop .tagline { font-size: 14px; font-style: italic; margin-top: 4px; text-align: center; }

        /* ---------- Judul ---------- */
        .judul { text-align: center; margin: 28px 0 24px; }
        .judul .atas { font-size: 16px; }
        .judul .bawah { font-size: 17px; font-weight: bold; text-decoration: underline; margin-top: 4px; text-transform: uppercase; }

        /* ---------- Info pegawai ---------- */
        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 20px;
            row-gap: 6px;
            margin-bottom: 26px;
        }
        .info .item { display: flex; }
        .info .label { width: 120px; }
        .info .nilai { flex: 1; font-weight: bold; }
        .info .nilai::before { content: ": "; font-weight: normal; margin-right: 4px; }

        /* ---------- Tabel gaji ---------- */
        table.gaji {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid var(--warna-tabel-border);
        }
        table.gaji th, table.gaji td {
            border: 1px solid var(--warna-tabel-border);
            padding: 9px 10px;
            text-align: left;
            vertical-align: top;
        }
        table.gaji thead th { background: var(--warna-tabel-bg); font-weight: bold; }
        table.gaji td.angka { text-align: right; }
        table.gaji tr.ringkas td, table.gaji tr.ringkas th { background: var(--warna-tabel-bg); font-weight: bold; }
        table.gaji tr.total-label th { background: var(--warna-tabel-bg); }
        table.gaji td.nominal-akhir {
            background: var(--warna-tabel-bg);
            color: var(--warna-nominal);
            font-size: 17px;
            font-weight: bold;
        }

        .catatan { margin-top: 16px; font-size: 13px; line-height: 1.45; }

        /* ---------- Footer Pengesahan & QR (TTE Modern) ---------- */
        .pengesahan-area {
            display: flex;
            justify-content: flex-end; /* Memindahkan ttd ke sebelah kanan */
            margin-top: 30px;
        }
        .ttd-box {
            text-align: left;
            width: max-content;
        }
        .ttd-box .tanggal-jabatan {
            margin-bottom: 8px;
        }
        .ttd-box .nama-ttd {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 5px;
            margin-bottom: 2px;
            font-size: 15px;
        }
        
        /* Badge Tanda Tangan Elektronik */
        .tte-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1.5px dashed var(--warna-utama); /* Garis putus-putus */
            background-color: #f4f8ff; /* Latar biru sangat muda */
            padding: 8px 12px;
            border-radius: 8px;
            margin: 10px 0;
            max-width: 320px;
        }
        .tte-badge img {
            width: 70px;
            height: 70px;
            padding: 2px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .tte-info {
            font-size: 10px;
            line-height: 1.4;
            color: var(--warna-teks);
        }
        .tte-info .tte-title {
            color: var(--warna-utama);
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .tte-info .tte-desc {
            color: #666;
            font-style: italic;
        }

        /* ---------- Cetak ---------- */
        .tombol-cetak {
            text-align: right;
            margin: 30px auto;
            max-width: 210mm;
        }
        .btn-print {
            background-color: var(--warna-utama);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-print:hover { background-color: #123570; }

        @page { size: A4; margin: 0; }
        @media print {
            body { background: #fff; }
            .halaman { margin: 0; box-shadow: none; border: none; }
            .tombol-cetak { display: none; }
        }
    </style>
</head>
<body>

<div class="tombol-cetak">
    <button onclick="window.print()" class="btn-print">🖨️ Cetak Slip Gaji / Simpan PDF</button>
</div>

<div class="halaman">
    
    <!-- ================= CUSTOM HEADER SHAPE (SVG) ================= -->
    <svg class="garis-atas-custom" viewBox="0 0 210 18" preserveAspectRatio="none">
        <defs>
            <linearGradient id="gradHeader" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#4F93F9" />
                <stop offset="100%" stop-color="#144CA3" />
            </linearGradient>
            <filter id="shadowHeader" x="-5%" y="-5%" width="110%" height="150%">
                <feDropShadow dx="0" dy="1.2" stdDeviation="0.8" flood-color="#000000" flood-opacity="0.25"/>
            </filter>
        </defs>
        <polygon points="0,0 210,0 210,8.5 65,8.5 50,16.5 0,16.5" fill="#f48634" filter="url(#shadowHeader)"/>
        <polygon points="0,0 210,0 210,7 65,7 50,15 0,15" fill="url(#gradHeader)"/>
    </svg>

    <!-- ================= KOP SURAT ================= -->
    <header class="kop">
        <div class="logo">
            <!-- Ganti dengan URL Logo Kampus Anda -->
            <img src="https://cwcu.ac.id/theme/assets/img/logo2.png" alt="Logo Universitas">
        </div>
        <div class="teks">
            <div class="baris-1">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</div>
            <div class="baris-2">UNIVERSITAS KRISTEN CIPTA WACANA (CW-CU)</div>
            <div class="alamat">Karel Satsui Tubun No. 28 A Kebonsari Street, Malang (65149)</div>
            <div class="kontak">website: www.cwcu.ac.id &nbsp;|&nbsp; email: malangukcw@gmail.com</div>
            <div class="tagline">"The Real Multicultural University"</div>
        </div>
    </header>

    <!-- ================= JUDUL ================= -->
    <div class="judul">
        <div class="atas">SLIP GAJI PEGAWAI</div>
        <div class="bawah">UNIVERSITAS KRISTEN CIPTA WACANA</div>
    </div>

    <!-- ================= INFO PEGAWAI ================= -->
    <section class="info">
        <div class="item">
            <span class="label">Nomor Slip</span>
            <span class="nilai">{{ sprintf('SLP/%s/%04d', $slip->periodeGaji->start_date?->format('Y/m'), $slip->id) }}</span>
        </div>
        <div class="item">
            <span class="label">Periode</span>
            <span class="nilai">{{ $slip->periodeGaji->nama ?? '-' }}</span>
        </div>
        <div class="item">
            <span class="label">Nama Pegawai</span>
            <span class="nilai">{{ $slip->karyawan->first_name ?? '' }} {{ $slip->karyawan->last_name ?? '' }}</span>
        </div>
        <div class="item">
            <span class="label">Unit Kerja</span>
            <span class="nilai">{{ $slip->karyawan->unitKerja->nama_unit ?? '-' }}</span>
        </div>
        <div class="item">
            <span class="label">Jabatan</span>
            <span class="nilai">{{ $slip->karyawan->jabatan ?? '-' }}</span>
        </div>
        <div class="item">
            <span class="label">Status</span>
            <span class="nilai">Pegawai {{ strtoupper($slip->karyawan->status_pegawai ?? '-') }}</span>
        </div>
        <div class="item">
            <span class="label">NIDN / NIPY</span>
            <span class="nilai">{{ $slip->karyawan->id_user ?? '-' }}</span>
        </div>
        <div class="item">
            <span class="label">Tanggal Cetak</span>
            <span class="nilai">{{ \Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->translatedFormat('d F Y') }}</span>
        </div>
    </section>

    <!-- ================= PERSIAPAN DATA TABEL ================= -->
    @php
        $tunjanganList = [];
        $potonganList = [];
        
        if($slip->gaji_pokok > 0) {
            $tunjanganList[] = ['nama' => 'Gaji Pokok', 'nominal' => $slip->gaji_pokok];
        }

        foreach($slip->detailGajiPeriodes as $detail) {
            if($detail->komponenGaji->type === 'tunjangan' && $detail->nominal > 0) {
                $tunjanganList[] = ['nama' => $detail->komponenGaji->nama, 'nominal' => $detail->nominal];
            } elseif($detail->komponenGaji->type === 'potongan' && $detail->nominal > 0) {
                $potonganList[] = ['nama' => $detail->komponenGaji->nama, 'nominal' => $detail->nominal];
            }
        }

        $maxRows = max(count($tunjanganList), count($potonganList));
    @endphp

    <!-- ================= TABEL GAJI ================= -->
    <table class="gaji">
        <thead>
            <tr>
                <th style="width:30%">Penghasilan (Upah)</th>
                <th style="width:20%">Jumlah</th>
                <th style="width:30%">Potongan</th>
                <th style="width:20%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @if($maxRows == 0)
                <tr>
                    <td colspan="4" class="text-center" style="text-align: center; font-style: italic; color: #777;">
                        - Tidak ada rincian komponen gaji pada periode ini -
                    </td>
                </tr>
            @else
                @for($i = 0; $i < $maxRows; $i++)
                    <tr>
                        <td>{{ $tunjanganList[$i]['nama'] ?? '' }}</td>
                        <td class="angka">
                            {{ isset($tunjanganList[$i]) ? 'Rp ' . number_format($tunjanganList[$i]['nominal'], 0, ',', '.') : '' }}
                        </td>
                        <td>{{ $potonganList[$i]['nama'] ?? '' }}</td>
                        <td class="angka">
                            {{ isset($potonganList[$i]) ? 'Rp ' . number_format($potonganList[$i]['nominal'], 0, ',', '.') : '' }}
                        </td>
                    </tr>
                @endfor
            @endif

            <tr class="ringkas">
                <td colspan="2">TOTAL BRUTO</td>
                <td colspan="2">TOTAL POTONGAN</td>
            </tr>
            <tr class="ringkas" style="font-size: 15px;">
                <td colspan="2" class="angka">Rp {{ number_format(($slip->gaji_pokok + $slip->total_tunjangan), 0, ',', '.') }}</td>
                <td colspan="2" class="angka">Rp {{ number_format($slip->total_potongan, 0, ',', '.') }}</td>
            </tr>

            <tr class="total-label">
                <th colspan="4" style="text-align: center; border-bottom: none; font-size: 13px;">GAJI BERSIH DITERIMA (Total Bruto - Total Potongan)</th>
            </tr>
            <tr>
                <td colspan="4" class="nominal-akhir" style="text-align: center;">
                    Rp {{ number_format($slip->gaji_bersih, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <p class="catatan"><strong>NB.</strong> Penandatanganan Surat Tanda Terima Gaji bertempat di ruang Front Office dilakukan maksimal H+3 setelah menerima Slip Gaji dari BAUK.</p>

    <!-- ================= PENGESAHAN & QR CODE (TTE) ================= -->
    <div class="pengesahan-area">
        <div class="ttd-box">
            <div class="tanggal-jabatan">
                <div>Malang, {{ $slip->periodeGaji->end_date ? $slip->periodeGaji->end_date->translatedFormat('d F Y') : '-' }}</div>
                <div>Kepala BAUK</div>
            </div>
            
            <!-- Kotak Stempel Tanda Tangan Elektronik -->
            <div class="tte-badge">
                @php 
                    $urlValidasi = url('/kepegawaian/rekap-gaji/' . Crypt::encryptString($slip->id) . '/slip'); 
                @endphp
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($urlValidasi) }}" alt="QR Validasi">
                <div class="tte-info">
                    <div class="tte-title">Telah Ditandatangani Secara Elektronik</div>
                    <div>Dokumen ini sah dan diterbitkan otomatis melalui Sistem Informasi Kepegawaian.</div>
                    <div class="tte-desc">Universitas Kristen Cipta Wacana</div>
                </div>
            </div>

            <div class="nama-ttd">M. Ibnu Shina, S.T., M.M</div>
            <div>NIPY. 19910624012201002</div>
        </div>
    </div>

    <div class="garis-bawah"></div>
</div>

</body>
</html>