<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Muro;
use App\Models\Subcategoria;
use App\Models\Contenido;
class File extends Model
{
    use HasFactory;
    protected $table = 'files';
    protected $fillable = [
        'nombre','descripcion','acceso','activo','privado','muro_id','subcategoria_id','url'
    ];

    public function muro(){
        return $this->belongsTo(Muro::class);
    }

    public function subcategoria(){
        return $this->belongsTo(Subcategoria::class);
    }

    public function contenidos(){
        return $this->hasMany(Contenido::class);
    }
}
