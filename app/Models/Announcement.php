<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = 'announcement';
    protected $primaryKey = 'id_news';
    public $timestamps = false;

    protected $fillable = [
        'judul_news',
        'isi_news',
        'image_news',
        'date_news',
    ];

    protected $casts = [
        'date_news' => 'date',
    ];

    /**
     * Route model binding key.
     */
    public function getRouteKeyName()
    {
        return 'id_news';
    }
}
