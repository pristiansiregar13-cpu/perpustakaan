<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = ['no_anggota', 'nama', 'telepon'];

public function loans()
{
    return $this->hasMany(Loan::class);
}
}
