<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Pai;
use App\Models\User;

class Ciudad extends Model
{
    use HasFactory, SoftDeletes;
    // protected $table = 'ciudads';
    // protected $fillable = [
    //     'nombre','descripcion','pai_id'
    // ];
    protected $guarded = [];

    public function pai(){
        return $this->belongsTo(Pai::class);
    }

    public function usuarios(){
        return $this->hasMany(User::class);
    }
}
