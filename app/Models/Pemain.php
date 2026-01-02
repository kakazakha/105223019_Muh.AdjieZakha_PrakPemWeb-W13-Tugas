<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemain extends Model
{
    protected $fillable = [
    'nama',
    'posisi',
    'nomor_punggung',
    'klub'
];
}
