<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\File;

class Contenido extends Model
{
    use HasFactory;
    protected $table = 'contenidos';
    protected $fillable = [
        'file_id','nombre','tipo','tamahno','duracion','archivo'
    ];

    public function file(){
        return $this->belongsTo(File::class);
    }
}
