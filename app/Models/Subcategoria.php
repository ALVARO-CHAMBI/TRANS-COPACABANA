<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Categoria;
use App\Models\File;

class Subcategoria extends Model
{
    use HasFactory;
    /*protected $table = 'subcategorias';
    protected $fillable = [
        'nombre','categoria_id'
    ];*/
    protected $guarded = [];

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }

    public function files(){
        return $this->hasMany(File::class);
    }
}
