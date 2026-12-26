<?php

namespace App\Models;

use App\Services\ImageStore;
use Illuminate\Database\Eloquent\Model;

class PostImage extends Model
{
    protected $fillable = ['path', 'caption', 'position'];

    public function url(int $width = 960): string
    {
        return ImageStore::url($this->path, $width);
    }
}
