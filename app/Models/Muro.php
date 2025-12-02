<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\File;

class Muro extends Model
{
    use HasFactory;
    protected $table = 'muros';
    protected $fillable = [
        'nombre','ubicacion','imagen','user_id'
    ];

    public function usuario(){
        return $this->belongsTo(User::class);
    }

    public function files(){
        return $this->hasMany(File::class);
    }
}
