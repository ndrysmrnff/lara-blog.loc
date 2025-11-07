<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    /**
     * Поля, которые можно массово назначать
     */
    protected $fillable = [
        'title',
        'content', 
        'image',
        'user_id'
    ];

    /**
     * Связь с пользователем
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Получить краткое описание статьи (первые 100 символов)
     */
    public function getExcerptAttribute()
    {
        return substr($this->content, 0, 100) . '...';
    }

    /**
     * Получить URL изображения
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-post.jpg');
    }
}