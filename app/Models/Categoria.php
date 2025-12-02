<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Subcategoria;

class Categoria extends Model
{
    use HasFactory,SoftDeletes;
   /*protected $table = 'categorias';
    protected $fillable = [
        'nombre','descripcion','imagen'
    ];*/

    protected $guarded = [];

    public function subcategorias(){
        return $this->hasMany(Subcategoria::class);
    }
}
