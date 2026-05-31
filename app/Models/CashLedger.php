<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CashLedger extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'financial_ledger';

    protected $fillable = [
        'ref_type',
        'ref_id',
        'transaction_code',
        'category',
        'sub_category',
        'description',
        'customer_name',
        'vehicle_info',
        'payment_method',
        'debit',
        'credit',
        'running_balance',
        'recorded_by_id',
        'transaction_date',
        'is_void',
        'void_reason',
        'voided_by_id',
        'voided_at',
    ];

    protected $casts = [
        'debit'            => 'decimal:2',
        'credit'           => 'decimal:2',
        'running_balance'  => 'decimal:2',
        'transaction_date' => 'date',
        'is_void'          => 'boolean',
        'voided_at'        => 'datetime',
    ];

    // Category constants (COA)
    const CATEGORIES_INCOME = [
        'Pendapatan Jasa'       => ['Service Ringan', 'Service Rutin', 'Tune Up', 'Injeksi', 'Ganti Oli'],
        'Penjualan Produk'      => ['Sparepart', 'Oli', 'Aksesoris'],
        'Pendapatan Lain'       => ['Deposit', 'Lainnya'],
    ];

    const CATEGORIES_EXPENSE = [
        'HPP'                   => ['HPP Sparepart', 'HPP Oli'],
        'Beban SDM'             => ['Gaji Pokok', 'Komisi Montir', 'Bonus', 'Gaji Karyawan'],
        'Beban Operasional'     => ['Sewa Ruko', 'Listrik', 'Air', 'Internet', 'Marketing', 'Transport', 'Perawatan Alat'],
        'Beban Administrasi'    => ['Biaya Bank', 'Pajak', 'ATK'],
        'Operasional Lain'      => ['Lainnya'],
    ];

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by_id');
    }

    public function voidedBy()
    {
        return $this->belongsTo(User::class, 'voided_by_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_void', false);
    }

    public function scopeIncome($query)
    {
        return $query->where('debit', '>', 0);
    }

    public function scopeExpense($query)
    {
        return $query->where('credit', '>', 0);
    }

    public function scopeForPeriod($query, $start, $end)
    {
        return $query->whereBetween('transaction_date', [$start, $end]);
    }

    /**
     * Generate a unique transaction code like TRX-20240531-001
     */
    public static function generateCode(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd');
        $last = static::where('transaction_code', 'like', $prefix . '%')
            ->orderByDesc('transaction_code')
            ->first();
        $seq = $last ? ((int) substr($last->transaction_code, -4)) + 1 : 1;
        return $prefix . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
