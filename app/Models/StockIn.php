<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
   use HasFactory;

   protected $table = "stock_ins";

   protected $primaryKey = 'id';


   public $incrementing = true;
   public $timestamps = true;

   protected $fillable = [
      'product_id',
      'quantity',
      'date',
      'note'
   ];

   protected $casts = [
        'quantity' => 'integer',
        'date' => 'date',
    ];

   public function productRelations()
   {
      return $this->belongsTo(Product::class, 'product_id', 'id');
   }
}
