<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Support\CatalogSlug;

class ChildSubCategory extends Model
{
    use HasFactory;
    
    protected $table = 'childsubcategories'; 
    protected $fillable = ['categoryId', 'subCategoryId', 'name', 'childSubCategoryImage', 'isDeleted', 'orderStatus'];    
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'categoryId','id');  // 'categoryId' is the foreign key
    }    
    
    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'subCategoryId','id');  // 'subCategoryId' is the foreign key
    }    

    public function getPublicUrlAttribute(): string
    {
        return 'child-sub-category/' . CatalogSlug::make($this->name);
    }
}
