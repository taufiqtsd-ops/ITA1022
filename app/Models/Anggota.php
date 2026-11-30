<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $fillable = ['nama', 'sekolah', 'ptn','julukan', 'foto', 'is_guru', 'urutan'];
}
