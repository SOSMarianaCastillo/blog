<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'url', 'user_id'];

    //relacion de uno a muchos

    public function user(){
        return $this->belongsTo('App\Models\User');
    }
}
