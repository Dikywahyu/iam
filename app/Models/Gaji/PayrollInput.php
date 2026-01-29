<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class PayrollInput extends Model
{
    use HasFactory, HasHashid;

    protected $appends = ['hashid'];
    protected $table = 'gaji_payroll_inputs'; // Menunjuk ke tabel input variabel bulanan

    protected $fillable = [
        'employee_id',
        'period_id',
        'variable_key', // Contoh: SKS_INPUT, LEMBUR_JAM
        'value',        // Nilai input (misal: 12, 5.5, 500000)
    ];

    // --- RELASI ---

    // Relasi: Input ini terikat pada satu Karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    // Relasi: Input ini terikat pada satu Periode Gaji
    public function period()
    {
        return $this->belongsTo(PayrollPeriod::class, 'period_id');
    }

    // Catatan: Model ini tidak memiliki relasi 'component' karena hanya menyimpan KEY variabel, 
    // yang kemudian dicocokkan dengan field 'formula' di SalaryComponent.
}
