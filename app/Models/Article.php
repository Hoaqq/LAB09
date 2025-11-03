<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    /**
     * Các cột được phép gán hàng loạt
     */
    protected $fillable = [
        'title',
        'body',
        'tags',
        'image_path',
        'user_id',
    ];

    /**
     * Quan hệ: mỗi bài viết thuộc về 1 user (tác giả)
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    /**
     * (Không cần override resolveRouteBinding) 
     * Laravel sẽ dùng Route Model Binding mặc định (Article::findOrFail).
     * Nếu bạn vẫn muốn custom, hãy cẩn thận để return một instance Eloquent thực.
     */
}
