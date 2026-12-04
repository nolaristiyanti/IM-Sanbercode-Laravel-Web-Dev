<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    protected $table = "products";

    protected $fillable = ["name", "image", "description", "price", "stock", "category_id"];

    public function category() {
        return $this->belongsTo(Category::class, "category_id");
    }

    // $product->formattedPrice()
    // public function formattedPrice() {
    //     return 'Rp ' . number_format($this->price, 2, ',', '.');
    // }

    // $product->formatted_price
    protected function formattedPrice(): Attribute {
        return Attribute::make(
            get: fn () => 'Rp' . number_format($this->price, 0, '', '.')
        );
    }
}
