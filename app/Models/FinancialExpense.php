<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class FinancialExpense extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'type',
        'category',
        'sub_category',
        'name',
        'amount',
        'expense_date',
        'notes',
        'vendor',
        'payment_method',
        'status',
        'receipt_path',
        'approved_by_id',
        'approved_at',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount'       => 'decimal:2',
        'approved_at'  => 'datetime',
    ];

    // Sub-categories by category
    const CATEGORIES = [
        'fixed' => [
            'Sewa Ruko'   => ['Sewa Bulanan', 'Sewa Tahunan'],
            'Internet'    => ['Tagihan Internet'],
            'Listrik'     => ['Tagihan PLN'],
            'Air'         => ['Tagihan Air'],
            'Gaji Tetap'  => ['Gaji Admin', 'Gaji Staff'],
        ],
        'variable' => [
            'Pembelian Sparepart' => ['Sparepart Motor', 'Oli', 'Aksesoris', 'Lainnya'],
            'Komisi Montir'       => ['Komisi Service', 'Komisi Sparepart'],
            'Bonus'               => ['Bonus Kinerja', 'Bonus Target', 'THR'],
            'Marketing'           => ['Iklan Online', 'Brosur', 'Promosi'],
            'Transport'           => ['Bensin', 'Parkir', 'Pengiriman'],
            'Perawatan Alat'      => ['Servis Alat', 'Beli Alat'],
            'ATK'                 => ['Alat Tulis', 'Nota', 'Faktur'],
            'Biaya Bank'          => ['Transfer', 'Admin Bank', 'Kartu Kredit'],
            'Pajak'               => ['PPN', 'PPh', 'Pajak Lainnya'],
            'Operasional Lain'    => ['Lainnya'],
        ],
    ];

    const PAYMENT_METHODS = ['cash', 'transfer', 'debit', 'credit'];

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function scopeFixed($query)
    {
        return $query->where('type', 'fixed');
    }

    public function scopeVariable($query)
    {
        return $query->where('type', 'variable');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'approved' => 'success',
            'pending'  => 'warning',
            'rejected' => 'danger',
            default    => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'approved' => 'Disetujui',
            'pending'  => 'Menunggu',
            'rejected' => 'Ditolak',
            default    => 'Unknown',
        };
    }
}
