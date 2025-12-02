<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Ciudad;

class Pai extends Model
{
    use HasFactory, SoftDeletes;
    // protected $table = 'pais';
    // protected $fillable = [
    //     'nombre','imagen','descripcion'
    // ];
    protected $guarded = [];
    public function ciudads(){
        return $this->hasMany(Ciudad::class);
    }
}
