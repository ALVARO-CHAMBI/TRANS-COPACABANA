<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Seguidor extends Model
{
    use HasFactory;
    protected $table = 'seguidors';
    protected $fillable = [
        'user_id','seguidor_id'
    ];

    public function usuario(){
        return $this->belongsTo(User::class);
    }

    public function seguidor(){
        return $this->belongsTo(User::class,'seguidor_id','users');
    }
}
