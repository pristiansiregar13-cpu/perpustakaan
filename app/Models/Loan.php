<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = ['member_id', 'book_id', 'tgl_pinjam', 'tgl_jatuh_tempo', 'tgl_kembali', 'status'];

    protected $casts = [
    'tgl_pinjam' => 'date',
    'tgl_jatuh_tempo' => 'date',
    'tgl_kembali' => 'date',
];

public function getDendaAttribute()
{
    $akhir = $this->tgl_kembali ?? now()->startOfDay();
    if ($akhir->gt($this->tgl_jatuh_tempo)) {
        return (int) $this->tgl_jatuh_tempo->diffInDays($akhir) * 1000;
    }
    return 0;
}

public function member()
{
    return $this->belongsTo(Member::class);
}

public function book()
{
    return $this->belongsTo(Book::class);
}
}
