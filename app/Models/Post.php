<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['title', 'description', 'image_path'])]


class Post extends Model
{
    use SoftDeletes;
    //


public function author()
{
    return $this->belongsTo(User::class);

}
}

