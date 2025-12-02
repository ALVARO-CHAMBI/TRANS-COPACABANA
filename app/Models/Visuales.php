<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Visuales extends Model
{
    use HasFactory;
    protected $table = 'movimiento_ojos';

    protected $guarded = [];
public function user()
{
    return $this->belongsTo(User::class);
}

}
