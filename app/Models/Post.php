<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'body', 'user_id', 'categoria_id'];

    //relacion de uno a muchos inversa

    public function user() {
        return $this->belongsTo('App\Models\User');
    }

    public function categoria() {
        return $this->belongsTo('App\Models\Categoria');
    }

    //relacion muchos a muchos polimorifca 

    public function posts() {
        return $this->morphToMany('App\Models\Tag','taggable');
    }
}
