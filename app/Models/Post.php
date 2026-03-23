<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /**
     * Get the user that owns the Post
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    protected $fillable = [
        'titulo',
        'descricao',
        'slug',
        'imagem_caminho',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
