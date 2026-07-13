<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Product extends Model
{
  use HasFactory;

    protected $table = "products";

    protected $primaryKey = 'id';


    public $incrementing = true;
    public $timestamps = true;

     protected $fillable = [
        'category_id',
        'supplier_id',
        'name',
        'stock',
        'price',
     ];

     protected $casts = [
        'stock' => 'integer',
        'price' => 'decimal:2', 
    ];

 public function categoryRelations() {
    return $this->belongsTo(Category::class, 'category_id', 'id');
}
public function supplierRelations() {
    return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
}

public function stockInRelations(){
  return $this->hasMany(StockIn::class, 'product_id', 'id');
}
public function stockOutRelations(){
  return $this->hasMany(StockIn::class, 'product_id', 'id');
}
}
