<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            
            // Metadata Dokumen
            $table->string('document_name');        // Nama Berkas (misal: Surat Keterangan Aktif)
            $table->string('signer_role');         // Bertindak sebagai (misal: Dekan, Kaprodi, Rektor)
            $table->string('signer_name');         // Nama Penandatangan/Pemilik Identitas
            $table->enum('identity_type', ['NIP', 'NIDN', 'NUPTK', 'NIY', 'NIK']); // Jenis Identitas
            $table->string('identity_number');     // Nomor Identitas
            
            // Token & Verification URL
            $table->string('token')->unique();      // Token Unik Validasi (misal: DOC-8X92K1A)
            $table->string('short_code')->unique(); // Custom/Random Shortlink Code (misal: verify-doc-123)
            
            // File Management
            $table->string('file_path')->nullable(); // Path file PDF setelah dibubuhi QR & diupload
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            
            $table->integer('scanned_count')->default(0); // Tracking scan validation
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_validations');
    }
};