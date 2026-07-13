<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Category extends Model
{
  use HasFactory;

    protected $table = "categories";

    protected $primaryKey = 'id';


    public $incrementing = true;
    public $timestamps = true;

     protected $fillable = [
        'name',
        'description',
     ];

       public function productRelations()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

      

}
