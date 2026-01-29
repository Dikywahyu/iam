<!-- View: gaji.cetak.slipgaji -->
<!DOCTYPE html>
<html>

<head>
    <title>Slip Gaji Pegawai</title>
    {{-- Gaya CSS Inline adalah KUNCI untuk DomPDF agar renderingnya akurat --}}
    {{-- Meta Tags SEO/WA --}}
    <meta property="og:title" content="Slip Gaji  ">
    <meta property="og:description" content="Dokumen Slip Gaji Anda yang sah. Periode:  ">
    <meta property="og:type" content="article"> 
    <meta property="og:url" content="{{ url()->full() }}">
    <style>
        @page {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
            background-image: url('file://{{ public_path("kop.jpg") }}');
            background-repeat: no-repeat;
            /* PENTING: Untuk memastikan gambar mengisi seluruh halaman */
            background-size: 100% 100%;
            /* atau cover */
            background-position: center top;
        }

        .slip-container {
            width: 100%;
             
            
            padding-top: 50mm;
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            padding-bottom: 0px;
            margin-bottom: 0px;
        }

        .header h4 {
            margin: 0;
            font-size: 12pt;
        }

        .info-pegawai,
        .info-slip,
        .detail-gaji {
            margin-bottom: 15px;
        }

        .info-pegawai {
            padding: 5mm 20mm 0mm 20mm;
        }

        .detail-gaji {
            padding: 5mm 20mm 0mm 20mm;
        }

        .info-pegawai table,
        .info-slip table,
        .detail-gaji table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-pegawai td,
        .info-slip td,
        .detail-gaji td {
            padding: 5px 0;
        }

        .detail-gaji th,
        .detail-gaji td {
            border: 1px solid #ccc;
            padding: 5px;
        }

        .detail-gaji th {
            background-color: #f4f4f4;
            text-align: left;
        }

        .total-row strong {
            font-size: 11pt;
        }

        .ttd {
            width: 100%;
            margin-top: 30px;
        }

        .ttd .kiri {
            float: left;
            width: 50%;
        }

        .ttd .kanan {
            float: right;
            width: 100%;
            text-align: right;
            padding-right: 20mm;
        }
    </style>
</head>

<body>

    @foreach ($employees as $employee)
    <div class="slip-container" style="page-break-after: {{ $loop->last ? 'auto' : 'always' }};">
        {{-- 1. HEADER --}}
        <div class="header">
            <p style="font-size: 12pt; margin: 0;">SLIP GAJI PEGAWAI</p>
            <h4 style="margin: 5px 0 0;"><u> UNIVERSITAS KRISTEN CIPTA WACANA</u></h4>
        </div>



        {{-- 3. INFORMASI PEGAWAI --}}
        <div class="info-pegawai">
            <table>
                <tr>
                    <td width="20%">Nomor Slip</td>
                    <td width="30%">: {{ \Carbon\Carbon::parse($period->end_date)->format('m.y') }}.{{ $employee->nik }}</td>
                    <td width="20%">Periode Pembayaran</td>
                    <td width="30%">: {{ \Carbon\Carbon::parse($period->end_date)->format('F Y') }}</td>
                </tr>
                <tr>
                    <td width="20%">Nama</td>
                    <td width="30%">: {{ $employee->name }}</td>
                    <td width="20%">Status Pegawai</td>
                    <td width="30%">: Tetap</td>
                </tr>
                <tr>
                    <td>NIDN/NIPY</td>
                    <td>: {{ $employee->nik }}</td>
                    <td>Jabatan</td>
                    <td>: {{ $employee->position->name ?? '-' }} {{ $employee->department->name ?? '-' }}</td>
                </tr>
            </table>
        </div>

        {{-- 4. DETAIL GAJI --}}
        <div class="detail-gaji">
            <table>
                <thead>
                    <tr>
                        <th width="25%">Penghasilan (Upah)</th>
                        <th width="25%" align="right">Jumlah</th>
                        <th width="25%" align="right">Potongan</th>
                        <th width="25%" align="right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $totalBruto = 0;
                    $totalPotongan = 0;
                
                    // Definisikan Konstanta Default (Fallback jika JSON tidak ada)
                    // Nilai ini harusnya diabaikan jika JSON formula diisi dengan benar.
                    $DEFAULT_SKS_LIMIT = 12;
                    $DEFAULT_EXCESS_RATE = 35000;
                    
                    // Map payrollInput ke lookup table
                    $inputLookup = $employee->payrollInput->pluck('value', 'variable_key')->map(fn($v) => (float)$v)->toArray();
                
                    // Pisahkan Tunjangan (Earnings) dan Potongan (Deductions)
                    $earnings = $employee->salaryDetail->filter(fn($d) => $d->component->type === 'Tunjangan');
                    $deductions = $employee->salaryDetail->filter(fn($d) => $d->component->type === 'Potongan');
                
                    // Cari jumlah baris terbanyak
                    $maxRows = max($earnings->count(), $deductions->count());
                
                    // =======================================================================
                    // FUNGSI PEMBANTU: MENGHITUNG DARI FORMULA JSON (Sama seperti di JS)
                    // =======================================================================
                    $calculateFormulaData = function ($detail, $inputLookup) use ($DEFAULT_SKS_LIMIT, $DEFAULT_EXCESS_RATE) {
                        $component = $detail->component;
                        if (!$component) return ['finalAmount' => 0, 'simulationText' => ''];
                    
                        $baseAmount = (float) $detail->amount;
                        $componentType = $component->calculation_type;
                        $finalAmount = $baseAmount;
                        $simulationText = '';
                        
                        // Cek apakah Fixed
                        if ($componentType !== 'Formula' || empty($component->formula)) {
                            return ['finalAmount' => $finalAmount, 'simulationText' => ''];
                        }
                
                        try {
                            // Parse string JSON dari kolom 'formula'
                            $formula = json_decode($component->formula, true);
                            
                            if (!$formula || !isset($formula['variable'])) {
                                throw new \Exception('Invalid formula structure');
                            }
                            
                            $variableKey = $formula['variable'];
                            $inputValue = $inputLookup[$variableKey] ?? 0;
                            $baseAmountFormatted = number_format($baseAmount, 0, ',', '.');
                
                            // --- Logika Simple Multiplier (Ex: SKS_TUNJ) ---
                            if (($formula['type'] ?? null) === 'simple_multiplier') {
                                $finalAmount = $inputValue * $baseAmount;
                                $simulationText = "(Simulasi: {$inputValue} x {$baseAmountFormatted})";
                
                            // --- Logika Conditional Multiplier (Ex: SKS_AJR) ---
                            } elseif (($formula['type'] ?? null) === 'cond_multiplier') {
                                // Ambil nilai dari JSON, ini akan membaca 45000 jika ada
                                $limit = $formula['limit'] ?? $DEFAULT_SKS_LIMIT;
                                $excessRate = $formula['excess_rate'] ?? $DEFAULT_EXCESS_RATE; 
                                $excessRateFormatted = number_format($excessRate, 0, ',', '.');
                                
                                if ($inputValue > $limit) {
                                    $sksNormal = $limit;
                                    $sksLebih = $inputValue - $limit;
                                    
                                    $amountNormal = $sksNormal * $baseAmount;
                                    $amountLebih = $sksLebih * $excessRate;
                
                                    $finalAmount = $amountNormal + $amountLebih;
                                    
                                    // Catatan simulasi yang menggunakan excessRate dari JSON
                                    $simulationText = "(Simulasi: {$sksNormal} x {$baseAmountFormatted} + {$sksLebih} x {$excessRateFormatted})";
                                    
                                } else {
                                    $finalAmount = $inputValue * $baseAmount;
                                    $simulationText = "(Simulasi: {$inputValue} x {$baseAmountFormatted})";
                                }
                            }
                            
                        } catch (\Exception $e) {
                            $finalAmount = 0; 
                            $simulationText = ' (Error Hitung Formula)';
                        }
                
                        return ['finalAmount' => $finalAmount, 'simulationText' => $simulationText];
                    };
                    // =======================================================================
                    @endphp
                
                    {{-- LOOPING Gaji dan Potongan secara SISI-SISI --}}
                    @for ($i = 0; $i < $maxRows; $i++)
                        <tr>
                        @php
                        // --- SISI PENGHASILAN (EARNING) ---
                        $earning = $earnings->get($i);
                        $earningName = $earning->component->name ?? '-';
                        $earningAmount = 0;
                        $simulationText = '';
                        
                        if ($earning) {
                            // Hitung menggunakan fungsi berbasis JSON
                            $result = $calculateFormulaData($earning, $inputLookup);
                            $earningAmount = $result['finalAmount'];
                            $simulationText = $result['simulationText'];
                
                            $totalBruto += $earningAmount;
                        }
                        @endphp
                
                            <td style="border-right: none;">
                                {{ $earningName }}
                                @if($simulationText)
                                    <br><small style="font-style: italic; color: #6c757d;">{{ $simulationText }}</small>
                                @endif
                            </td>
                            <td align="right" style="border-left: none;">
                                @if($earningAmount > 0)
                                Rp {{ number_format($earningAmount, 0, ',', '.') }}
                                @endif
                            </td>
                
                        @php
                        // --- SISI POTONGAN (DEDUCTION) ---
                        $deduction = $deductions->get($i);
                        $deductionAmount = 0;
                        $deductionName = '-';
                        $deductionSimulation = '';
                
                        if ($deduction) {
                            $deductionName = $deduction->component->name ?? '-';
                            
                            // ASUMSI: Potongan Fixed, atau Anda dapat menambahkan logika JSON untuk potongan di sini juga.
                            $deductionAmount = (float) $deduction->amount;
                
                            $totalPotongan += $deductionAmount;
                        }
                        @endphp
                
                            <td style="border-right: none;">
                                {{ $deductionName }}
                                @if($deductionSimulation)
                                    <br><small style="font-style: italic; color: #6c757d;">{{ $deductionSimulation }}</small>
                                @endif
                            </td>
                            <td align="right" style="border-left: none;">
                                @if($deductionAmount > 0)
                                Rp {{ number_format($deductionAmount, 0, ',', '.') }}
                                @endif
                            </td>
                        </tr>
                    @endfor
                
                    ---
                
                    {{-- TOTAL BARIS --}}
                    <tr class="total-row">
                        <th colspan="2">TOTAL BRUTO</th>
                        <th colspan="2" align="right">TOTAL POTONGAN</th>
                    </tr>
                    <tr class="total-row">
                        <th align="right" colspan="2">Rp {{ number_format($totalBruto, 0, ',', '.') }}</th>
                        <th align="right" colspan="2">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</th>
                    </tr>
                
                    ---
                
                    {{-- GAJI BERSIH --}}
                    <tr style="background-color: #e0f7fa;">
                        <th colspan="4">GAJI BERSIH DITERIMA (Total Bruto - Total Potongan)</th>
                    </tr>
                    <tr style="background-color: #e0f7fa;">
                        <th colspan="4" align="right">
                            <strong style="color: #00796b; font-size: 1.2em;">Rp {{ number_format($totalBruto - $totalPotongan, 0, ',', '.') }}</strong>
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- 5. CATATAN & TANDA TANGAN --}}
        <div style="margin: 5mm 20mm 0mm 20mm; font-size: 9pt;">
            <p style="margin: 0;">NB. Penandatanganan Surat Tanda Terima Gaji bertempat di ruang Front Office dilakukan maksimal H+3 setelah menerima Slip Gaji dari BAUK</p>
        </div>

        <div class="ttd">
            <div class="kanan">
                <p style="margin-bottom: 20px;">Malang,{{ \Carbon\Carbon::parse($period->end_date)->format('d F Y') }} <br> Kepala BAUK</p>
                {{-- PENTING: GANTI TANDA TANGAN DENGAN QR CODE URL AKTIF --}}
                <p style="margin-bottom: 5px;">
                    @php
                    // ... (Kode FQCN dan new \Endroid\QrCode\QrCode($activeUrl) sudah benar) ...

                    $activeUrl = url()->full();

                    // 1. BUAT INSTANCE BARU DENGAN OPERATOR 'NEW'
                    $qrCode = new \Endroid\QrCode\QrCode($activeUrl);



                    // ... (Lanjutkan ke writer) ...
                    $writer = new \Endroid\QrCode\Writer\PngWriter();
                    $result = $writer->write($qrCode);
                    $qrCodeBase64 = base64_encode($result->getString());

                    @endphp

                    <img src="data:image/png;base64,{{ $qrCodeBase64 }}"
                        alt="QR Code Verifikasi"
                        width="100px" />
                </p>
                <p><u> M. Ibnu Shina, S.T., M.M</u><br>NIPY. 19910624012201002</p>
            </div>
            <div style="clear: both;"></div>
        </div>

    </div>
    @endforeach

</body>

</html>