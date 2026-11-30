<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function store()
    {
        return $this->belongsTo(UserStore::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function categories() {
        return $this->belongsToMany(ProductCategory::class, 'product_category_pivots');
    }

}
