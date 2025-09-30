<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Stmt\Return_;

class Curso extends Model
{
    use HasFactory;

    //protected $fillable =['name','descripcion','categoria'];
    
    protected $guarded =['status']; 

    public function getRouteKeyName()
    {
        
    return 'name';
        
    }
}
