<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    protected $table = 'komentar';
    protected $fillable = ['nama', 'isi', 'news_id'];

    // Relasi: Komentar belongs to News (Many to One)
    public function news()
    {
        return $this->belongsTo(News::class, 'news_id');
    }
}
