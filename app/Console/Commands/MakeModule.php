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
        $input = $this->argument('name');
        $parts = explode('.', $input);

        if (count($parts) < 2) {
            $this->error("Gunakan format: folder.nama (contoh: surat.pengajuansurat)");
            return;
        }

        $folder = Str::studly($parts[0]);
        $className = Str::studly($parts[1]);
        $tableName = Str::snake(Str::pluralStudly($className));

        // 1. Buat Model (Tanpa -m)
        $this->call('make:model', ['name' => "$folder/$className"]);

        // 2. Custom Migration (Tulis file manual)
        $this->generateMigration($folder, $tableName);

        // 3. Custom Controller (Resource)
        $this->call('make:controller', ['name' => "$folder/{$className}Controller", '--resource' => true]);

        // 4. Custom Views
        $this->generateViews($folder, $className);

        $this->info("✅ Module $className di folder $folder Berhasil Dibuat!");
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

    protected function generateViews($folder, $className)
    {
        $viewPath = resource_path('views/' . Str::lower($folder) . '/' . Str::lower(Str::kebab($className)));

        if (!File::exists($viewPath)) {
            File::makeDirectory($viewPath, 0755, true);
        }

        $files = ['index', 'create', 'edit', 'show'];
        foreach ($files as $file) {
            $fullPath = "$viewPath/$file.blade.php";
            $content = "\n@extends('layouts.app')\n\n@section('content')\n    <h1>Halaman $file $className</h1>\n@endsection";
            File::put($fullPath, $content);
        }

        $this->line("<info>Created Views in:</info> $viewPath");
    }
}
