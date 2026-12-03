<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news';
    protected $primaryKey = 'id_news';
    public $timestamps = false;

    protected $fillable = [
        'judul_news',
        'isi_news',
        'image_news',
        'date_news',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image_news) {
            return null;
        }

        if (preg_match('#^https?://#i', $this->image_news)) {
            return $this->image_news;
        }

        return route('news.image', $this->getKey());
    }

    public function getPlainTextContentAttribute(): string
    {
        $content = html_entity_decode((string) $this->isi_news, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $content = preg_replace('/<\s*br\b[^>]*\/?>/i', "\n", $content);
        $content = preg_replace('/<\/\s*(?:p|div|li|h[1-6])\s*>/i', "\n", $content);

        return trim(html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'id_news';
    }
}
