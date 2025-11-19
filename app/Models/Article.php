<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Image;


class Article extends Model

{
    
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}

    use HasFactory;
    protected $fillable = [
    'title', 'description', 'price', 'category_id', 'user_id'
    ];


public function setAccepted($value){
    $this->is_accepted = $value;
    $this->save();
    return true;
}


public static function toBeRevisedCount(){
    return Article::where('is_accepted', null)->count();
}


public function images(): HasMany {
    return $this->hasMany(Image::class);
}





}

