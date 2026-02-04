<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModule extends Command
{
    protected $signature = 'make:module {name}';
    protected $description = 'Buat Model, Migration, Controller, dan View Full Custom';

    public function handle()
    {
        $input = $this->argument('name'); // feeder.Kelas.PesertaKelaskuliah
        $parts = explode('.', $input);

        if (count($parts) < 2) {
            $this->error("Gunakan format: folder.nama atau folder.subfolder.nama");
            return;
        }

        // Ambil elemen terakhir sebagai nama Class
        $classNameRaw = array_pop($parts);
        $className = Str::studly($classNameRaw);

        // Sisanya digabung kembali menjadi path folder
        // feeder.Kelas -> feeder/Kelas
        $folderPath = collect($parts)->map(fn($p) => Str::studly($p))->implode('/');

        // Nama tabel tetap dari nama class terakhir
        $tableName = Str::snake(Str::pluralStudly($className));


        // 1. Custom Migration
        $this->generateMigration($folderPath, $tableName);

        // 2. Buat Model (Namespace akan otomatis mengikuti path)
        $this->call('make:model', ['name' => "$folderPath/$className"]);

        // 3. Custom Controller
        $this->call('make:controller', [
            'name' => "$folderPath/{$className}Controller",
            '--resource' => true
        ]);

        // 4. Custom Views (Ubah path jadi lowercase untuk convention)
        $viewFolderPath = collect($parts)->map(fn($p) => Str::lower($p))->implode('/');
        $this->generateViews($viewFolderPath, $className);

        $this->info("✅ Module $className di folder $folderPath Berhasil Dibuat!");
    }

    protected function generateMigration($folder, $tableName)
    {
        $timestamp = date('Y_m_d_His');
        $filename = "{$timestamp}_create_{$tableName}_table.php";

        // Tentukan path folder migrasi (misal: database/migrations/Surat)
        $directoryPath = database_path("migrations/$folder");
        $path = "$directoryPath/$filename";

        // CEK & BUAT FOLDER JIKA BELUM ADA
        if (!File::exists($directoryPath)) {
            // recursive: true agar bisa membuat nested folder jika diperlukan
            File::makeDirectory($directoryPath, 0755, true);
        }

        // Template migrasi custom
        $content = "<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('$tableName', function (Blueprint \$table) {
            \$table->id(); 
            \$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('$tableName');
    }
};";

        File::put($path, $content);
        $this->line("<info>Created Migration in $folder:</info> $filename");
    }

    protected function generateViews($folderPath, $className)
    {
        // Mengubah folder path menjadi lowercase (misal: feeder/kelas)
        $folderPathLower = Str::lower(str_replace('\\', '/', $folderPath));
        $directoryPath = resource_path('views/' . $folderPathLower);

        // Ambil nama file dari className (misal: PesertaKelaskuliah -> peserta-kelaskuliah)
        $fileName = Str::lower(Str::kebab($className));
        $fullPath = "$directoryPath/$fileName.blade.php";

        // CEK & BUAT FOLDER JIKA BELUM ADA
        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0755, true);
        }

        // Template content
        $content = "@extends('layouts.app')

@section('content')
    <h1>Halaman $className</h1>
    @endsection";

        File::put($fullPath, $content);

        $this->line("<info>Created View File:</info> $fullPath");
    }
}
