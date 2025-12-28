<?php

namespace App\Models;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class ShorturlHit extends Model
{
    public $table = 'short_url_hits';
    protected $fillable = [
        'short_url_id',
        'ip_address',
        'client_id',
        'user_id',
    ];


    public function shortUrl(){
        return $this->belongsTo(ShortUrl::class, 'short_url_id', 'id');
    }

    public function client(){
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
