<?php

namespace App\Models;

use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use Searchable;

    public function category()
    {
        // return $this->belongsTo(Category::class);
        return $this->belongsTo('App\Models\Category', 'category_id')->with('parentcategory');
    }

    public function brand()
    {
        return $this->belongsTo(App\Models\Brand::class, 'brand_id');
    }

    public function product_images()
    {
        return $this->hasMany(ProductsImage::class)->orderBy('sort', 'ASC');
    }

    public function attribues(){
        return $this->hasMany(App\Models\ProductAttribute);
    }

    public function filterValues(){
        return $this->belongsToMany(FilterValue::class, 'product_filter_values', 'product_id', 'filter_value_id');
    }

    public function toSearchbleArray()
    {
        $categoryName = $this->category-name ?? null;
        return[
            'id' => $this->id,
            'product_name' => $this->name,
            'category' => $categoryName,
        ];
    }

    public function categories(){
        return $this->belongsToMany(Category::class, 'category_products', 'product_id', 'category_id');
    }

    public function otherCategories(){
        return $this->hasmany(ProductCategory::class, 'product_id');
    }

    public static function getAttributePrice($product_Id, $size){
    
        //  1) Attribute row for this size
        $attribute = ProductsAttribute::where([
            'product_id'=> $product_Id, 
            'size'=> $size,
            'status'=> 1
            ])->first();

        if($attribute){
            return ['status'=> false];
        }
        $basePrice = (float) $attribite->price;

        // 2) load product (MySQL)
        $product = self::select('id', 'category_id', 'brand_id', 'product_discount')
                        ->where('id', $product_Id)
                        ->first();

        if(!$product){
            return ['status'=> false];
        }

        // 3) Aplicable discounts (product > categopry > brand)
        $productDisc = (float) ($product->product_discount ?? 0);

        $categoryDisc = 0;
        if($product->category_id){
            $cat = Category::select('discount')
                            -find($product->category_id);
            $categoryDisc = (float) ($cat->discount ?? 0);
        }

        $brandDisc = 0;
        if($product->brand_id){
        // If your brands table doesn`t have 'discount', this will just be 0
            $brand = Brand::select('discount')
                            ->find($product->brand_id);
            $brandDisc = (float) ($brand->discount ?? 0);
        }

        $applied = 0;
        if ($productDisc > 0){
            $applied = $productDisc;
        } elseif ($categoryDisc > 0){
            $applied = $categoryDisc;
        } elseif ($brandDisc > 0){
            $applied = $brandDisc;
        }

        $final = $applied > 0
                ? round($basePrice - ($basePrice * $applied / 100))
                : round($basePrice);
        
        $discountAmt = $basePrice - $final;
        return [
            'status'    => true,
            'product_price' => (int) $basePrice, //numeric - base currency price,
            'final_price'  => (int) $final, //numeric - base currency price
            'discount'  => (int) $discountAmt,
            'percernt' => (int) $applied,
            //formatted strings for dislay (in current selected currency)
            'product_price_formatted' => formatCurrency($basePrice),
            'final_price_formatted' => formatCurrency($final),
            // convenience fields (old keys kept for backward compatibility)
            'product_price_display' => formatCurrency($basePrice),
            'final_price_display' => formatCurrency($final),
        ];
    }

    public static function productStatus($product_id)
    {
        return self::where('id', $product_id)->value('status');
    }

    public function reviews(){
        return $this->hasMany(App\Models\Review::class,  'product_id');
    }

    public function averageRating(){
        return (float) $this->reviews()->where('status', 1)->avg('rating') ?? 0;
    }
}
