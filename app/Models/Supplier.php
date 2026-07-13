<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Supplier extends Model
{
  use HasFactory;

    protected $table = "suppliers";

    protected $primaryKey = 'id';


    public $incrementing = true;
    public $timestamps = true;

     protected $fillable = [
        'name',
        'phone',
        'address',
     ];

     public function productRelations()
    {
        return $this->hasMany(Product::class, 'supplier_id', 'id');
    }
}
