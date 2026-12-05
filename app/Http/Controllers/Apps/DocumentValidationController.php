<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Apps\DocumentValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use setasign\Fpdi\Fpdi;

class DocumentValidationController extends Controller
{
    // ---------------------------------------------------------
    // 1. HALAMAN & CRUD UTAMA
    // ---------------------------------------------------------
    public function index()
    {
        $documents = DocumentValidation::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('apps.document_validations', compact('documents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_name'   => 'required|string|max:255',
            'signer_role'     => 'required|string|max:100',
            'signer_name'     => 'required|string|max:255',
            'identity_type'   => 'required|in:NIP,NIDN,NUPTK,NIY,NIK',
            'identity_number' => 'required|string|max:50',
            'short_code'      => 'nullable|alpha_dash|max:50|unique:document_validations,short_code',
        ]);

        $token = 'DOC-' . strtoupper(Str::random(10));
        $shortCode = $request->short_code ?: Str::slug($request->document_name) . '-' . Str::random(4);

        DocumentValidation::create([
            'user_id'         => Auth::id(),
            'document_name'   => $request->document_name,
            'signer_role'     => $request->signer_role,
            'signer_name'     => $request->signer_name,
            'identity_type'   => $request->identity_type,
            'identity_number' => $request->identity_number,
            'token'           => $token,
            'short_code'      => $shortCode,
            'status'          => 'pending',
        ]);

        return redirect()->back()->with('success_msg', 'Metadokumen berhasil dibuat! Silakan unduh QR Code.');
    }

    public function destroy($id)
    {
        $doc = DocumentValidation::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
    
        if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
            Storage::disk('public')->delete($doc->file_path);
        }
    
        $doc->delete();
    
        return redirect()->back()->with('success_msg', 'Dokumen berhasil dihapus.');
    }

    public function viewPdf($id)
    {
        $doc = DocumentValidation::where('id', $id)->firstOrFail();
    
        if (!$doc->file_path || !Storage::disk('public')->exists($doc->file_path)) {
            abort(404, 'File PDF tidak ditemukan di server.');
        }
    
        $filePath = Storage::disk('public')->path($doc->file_path);
    
        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"'
        ]);
    }

    public function verifyPublic($short_code)
    {
        $doc = DocumentValidation::where('short_code', $short_code)->firstOrFail();
        $doc->increment('scanned_count');
        return view('apps.public_verify', compact('doc'));
    }

    public function uploadSignedDocument(Request $request, $id)
    {
        $request->validate([
            'signed_file' => 'required|mimes:pdf|max:10240',
        ]);

        $doc = DocumentValidation::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
            Storage::disk('public')->delete($doc->file_path);
        }

        $path = $request->file('signed_file')->store('validations/documents', 'public');
        $doc->update(['file_path' => $path, 'status' => 'verified']);

        return redirect()->back()->with('success_msg', 'Berkas PDF terbubuh QR berhasil diunggah dan diverifikasi!');
    }

    // ---------------------------------------------------------
    // 2. PEMBUBUHAN INTERAKTIF (DRAG & DROP FPDI)
    // ---------------------------------------------------------
    public function getQrData($id)
    {
        $doc = DocumentValidation::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $url = route('verify.document', $doc->short_code);

        try {
            return response()->json([
                'data' => $this->generateQrSvgWithLogo($url, $doc),
                'url'  => $url
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal generate QR Code: ' . $e->getMessage()], 500);
        }
    }

    public function stampQrToPdf(Request $request, $id)
    {
        $request->validate([
            'signed_file' => 'required|mimes:pdf|max:10240',
            'page_number' => 'required|integer|min:1',
            'x'           => 'required|numeric',
            'y'           => 'required|numeric',
            'qr_width'    => 'required|numeric',
            'pdf_width'   => 'required|numeric',
            'pdf_height'  => 'required|numeric',
        ]);
    
        $doc = DocumentValidation::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
    
        $publicTempDir = public_path('temp_qr');
        if (!file_exists($publicTempDir)) {
            @mkdir($publicTempDir, 0777, true);
        }
    
        $tempQrPath = $publicTempDir . '/qr_' . $doc->id . '_' . time() . '.png';
    
        try {
            $url = route('verify.document', $doc->short_code);
    
            // Generate PNG Persegi Panjang (24-bit TrueColor)
            $this->saveQrAsTrueColorPng($url, $tempQrPath, $doc);
    
            if (!file_exists($tempQrPath) || filesize($tempQrPath) === 0) {
                throw new \Exception("Gagal membuat file temporary QR Code di server.");
            }
    
            $tempPdfPath = $request->file('signed_file')->getPathname();
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($tempPdfPath);
            $targetPage = (int) $request->page_number;
    
            for ($i = 1; $i <= $pageCount; $i++) {
                $templateId = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($templateId);
    
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId);
    
                if ($i === $targetPage) {
                    $scaleX = $size['width'] / $request->pdf_width;
                    $scaleY = $size['height'] / $request->pdf_height;
    
                    $finalX = $request->x * $scaleX;
                    $finalY = $request->y * $scaleY;
                    $finalWidth = $request->qr_width * $scaleX;
    
                    $pdf->Image($tempQrPath, $finalX, $finalY, $finalWidth);
                }
            }
    
            $fileName = 'validations/signed_' . time() . '_' . Str::slug($doc->document_name) . '.pdf';
            $destinationPath = storage_path('app/public/' . $fileName);
    
            if (!file_exists(dirname($destinationPath))) {
                @mkdir(dirname($destinationPath), 0777, true);
            }
    
            $pdf->Output($destinationPath, 'F');
    
            if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
                Storage::disk('public')->delete($doc->file_path);
            }
    
            $doc->update(['file_path' => $fileName, 'status' => 'verified']);
    
            return response()->json(['status' => 'success', 'message' => 'Dokumen berhasil dibubuhi QR Code!']);
    
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal membubuhi QR: ' . $e->getMessage()], 500);
        } finally {
            if (isset($tempQrPath) && file_exists($tempQrPath)) {
                @unlink($tempQrPath);
            }
        }
    }

    // ---------------------------------------------------------
    // 3. PRIVATE HELPER (GENERATOR GAMBAR & SVG)
    // ---------------------------------------------------------

    /**
     * Preview Web: Generate SVG Lebar dengan Teks Keterangan
     */
    private function generateQrSvgWithLogo($url, $doc)
    {
        $options = new QROptions([
            'version'    => -1, 
            'maxVersion' => 40, 
            'eccLevel'   => 'H', 
            'outputType' => 'svg',
            'margin'     => 0, 
        ]);
        $svgRaw = (new QRCode($options))->render($url);
    
        if (strpos($svgRaw, 'data:image/svg+xml;base64,') === 0) {
            $svgRaw = base64_decode(substr($svgRaw, 26));
        }
    
        $origWidth = 45; 
        $origHeight = 45;
    
        // 1. PERLEBAR CANVAS & UBAH UKURAN UTAMA SVG LEBIH DULU
        preg_match('/viewBox="([^"]+)"/', $svgRaw, $matches);
        if (isset($matches[1])) {
            $vb = explode(' ', $matches[1]);
            $origWidth = (float)$vb[2];
            $origHeight = (float)$vb[3];
            
            $newWidth = $origWidth * 2.9; 
            $svgRaw = str_replace('viewBox="'.$matches[1].'"', 'viewBox="0 0 '.$newWidth.' '.$origHeight.'"', $svgRaw);
            $svgRaw = preg_replace('/(<svg[^>]*?)width="[^"]+"/', '$1width="100%"', $svgRaw);
            $svgRaw = preg_replace('/(<svg[^>]*?)height="[^"]+"/', '$1height="100%"', $svgRaw);
    
            $textX = $origWidth * 1.05;
            $dateStr = $doc->created_at->translatedFormat('d F Y');
            $signer = $doc->signer_name;
    
            // PERBAIKAN: Font lebih besar, Y-axis lebih rapat & sejajar dengan tinggi QR
            $textGroup = sprintf(
                '<g font-family="Arial, sans-serif" fill="#333">
                    <text x="%s" y="%s" font-size="%s" font-weight="bold" fill="#000">VALIDASI DIGITAL</text>
                    <text x="%s" y="%s" font-size="%s">Telah disetujui oleh:</text>
                    <text x="%s" y="%s" font-size="%s" font-weight="bold" fill="#000">%s</text>
                    <text x="%s" y="%s" font-size="%s">Pada: %s</text>
                </g>',
                $textX, $origHeight * 0.28, $origHeight * 0.090, // Judul (Y: 28%, Size: 9%)
                $textX, $origHeight * 0.46, $origHeight * 0.065, // Sub 1 (Y: 46%, Size: 6.5%)
                $textX, $origHeight * 0.66, $origHeight * 0.105, $signer, // Nama (Y: 66%, Size: 8.5%)
                $textX, $origHeight * 0.84, $origHeight * 0.095, $dateStr // Tanggal (Y: 84%, Size: 6.5%)
            );
            $svgRaw = str_replace('</svg>', $textGroup . '</svg>', $svgRaw);
        }
    
        // 2. TAMBAHKAN LOGO KAMPUS DI TENGAH QR
        $logoUrl = 'https://cwcu.ac.id/theme/assets/img/logo2.png';
        $logoContent = @file_get_contents($logoUrl);
        if ($logoContent) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode($logoContent);
            
            // PERBAIKAN: Logo dikecilkan ke 18% (0.18)
            $logoSize = $origWidth * 0.18; 
            $x = ($origWidth - $logoSize) / 2;
            $y = ($origHeight - $logoSize) / 2;
            
            $bgPad = $origWidth * 0.015; 
            $bgSize = $logoSize + ($bgPad * 2);
            $bgX = $x - $bgPad;
            $bgY = $y - $bgPad;
            
            $logoGroup = sprintf(
                '<g>
                    <rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" fill="#ffffff" rx="1" />
                    <image x="%.2f" y="%.2f" width="%.2f" height="%.2f" href="%s" />
                </g>',
                $bgX, $bgY, $bgSize, $bgSize,
                $x, $y, $logoSize, $logoSize, $logoBase64
            );
            $svgRaw = str_replace('</svg>', $logoGroup . '</svg>', $svgRaw);
        }
    
        return 'data:image/svg+xml;base64,' . base64_encode($svgRaw);
    }
    
    /**
     * Stempel PDF: Generate PNG 24-bit RGB (Canvas Lebar + Teks) untuk FPDI
     */
    private function saveQrAsTrueColorPng($url, $savePath, $doc)
    {
        $options = new QROptions(['version' => -1, 'eccLevel' => 'H', 'outputType' => 'png', 'scale' => 10, 'imageBase64' => true]);
        $qrOutput = (new QRCode($options))->render($url);
    
        if (strpos($qrOutput, 'base64,') !== false) {
            $qrOutput = explode('base64,', $qrOutput)[1];
        }
        $binaryPng = base64_decode(trim($qrOutput));
    
        if (!$binaryPng || strpos($binaryPng, "\x89PNG") !== 0) {
            $apiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&margin=1&format=png&data=' . urlencode($url);
            $binaryPng = @file_get_contents($apiUrl);
        }
    
        $srcImg = @imagecreatefromstring($binaryPng);
        if (!$srcImg) throw new \Exception("Server gagal memproses konversi gambar QR.");
    
        $qrWidth  = imagesx($srcImg);
        $qrHeight = imagesy($srcImg);
        
        $canvasWidth = (int)($qrWidth * 2.7);
        $trueColorImg = imagecreatetruecolor($canvasWidth, $qrHeight);
        
        $white = imagecolorallocate($trueColorImg, 255, 255, 255);
        $black = imagecolorallocate($trueColorImg, 0, 0, 0);
        $gray  = imagecolorallocate($trueColorImg, 80, 80, 80);
        imagefill($trueColorImg, 0, 0, $white);
    
        imagecopy($trueColorImg, $srcImg, 0, 0, 0, 0, $qrWidth, $qrHeight);
        
        $logoUrl = 'https://cwcu.ac.id/theme/assets/img/logo2.png';
        $logoContent = @file_get_contents($logoUrl);
        if ($logoContent) {
            $logoImg = @imagecreatefromstring($logoContent);
            if ($logoImg) {
                imagealphablending($logoImg, true); imagesavealpha($logoImg, true);
                $logoWidth = imagesx($logoImg); $logoHeight = imagesy($logoImg);
                
                // PERBAIKAN: Logo fisik dikecilkan maksimal 18% dari lebar QR
                $maxLogoSize = $qrWidth * 0.18; 
                $scale = $maxLogoSize / max($logoWidth, $logoHeight);
                $targetLogoWidth = (int)($logoWidth * $scale);
                $targetLogoHeight = (int)($logoHeight * $scale);
                
                $dstX = (int)(($qrWidth - $targetLogoWidth) / 2);
                $dstY = (int)(($qrHeight - $targetLogoHeight) / 2);
                
                $padding = 8;
                imagefilledrectangle($trueColorImg, $dstX - $padding, $dstY - $padding, $dstX + $targetLogoWidth + $padding, $dstY + $targetLogoHeight + $padding, $white);
                imagecopyresampled($trueColorImg, $logoImg, $dstX, $dstY, 0, 0, $targetLogoWidth, $targetLogoHeight, $logoWidth, $logoHeight);
                imagedestroy($logoImg);
            }
        }
    
        $textX = $qrWidth + ($qrWidth * 0.05);
        $dateStr = $doc->created_at->translatedFormat('d F Y');
        $fontPath = public_path('fonts/arial.ttf'); 
        
        if (file_exists($fontPath)) {
            // PERBAIKAN: Ukuran font lebih besar (7% - 6.5%) dan Posisi (Y) lebih rapat
            $fsTitle = $qrHeight * 0.080;
            $fsName  = $qrHeight * 0.085;
            $fsText  = $qrHeight * 0.075;
            
            imagettftext($trueColorImg, $fsTitle, 0, $textX, $qrHeight * 0.28, $black, $fontPath, "VALIDASI DIGITAL");
            imagettftext($trueColorImg, $fsText, 0, $textX, $qrHeight * 0.46, $gray, $fontPath, "Telah disetujui oleh:");
            imagettftext($trueColorImg, $fsName, 0, $textX, $qrHeight * 0.66, $black, $fontPath, $doc->signer_name);
            imagettftext($trueColorImg, $fsText, 0, $textX, $qrHeight * 0.84, $gray, $fontPath, "Pada: " . $dateStr);
        } else {
            // Fallback: Cetak bergeser 1 pixel agar teks terlihat lebih tebal dan jelas
            $textX = (int)($qrWidth + ($qrWidth * 0.04));
            
            // Cetak tebal dengan menumpuk koordinat x+1
            foreach ([0, 1] as $offset) {
                imagestring($trueColorImg, 5, $textX + $offset, (int)($qrHeight * 0.22), "VALIDASI DIGITAL", $black);
                imagestring($trueColorImg, 3, $textX + $offset, (int)($qrHeight * 0.42), "Telah disetujui oleh:", $gray);
                imagestring($trueColorImg, 5, $textX + $offset, (int)($qrHeight * 0.62), $doc->signer_name, $black);
                imagestring($trueColorImg, 3, $textX + $offset, (int)($qrHeight * 0.82), "Pada: " . $dateStr, $gray);
            }
        }
    
        imagepng($trueColorImg, $savePath, 0, PNG_NO_FILTER);
        imagedestroy($srcImg);
        imagedestroy($trueColorImg);
    }
}