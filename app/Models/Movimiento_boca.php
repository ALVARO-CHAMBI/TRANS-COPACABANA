<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento_boca extends Model
{
    use HasFactory;
    protected $table = 'movimiento_boca';
    protected $guarded = [];
    public function user()
{
    return $this->belongsTo(User::class);
}

}
