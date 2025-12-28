<?php

namespace App\Models;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    public $table ='short_urls';
    protected $fillable = [
        'client_id',
        'user_id',
        'original_url',
        'short_code',
    ];

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(ShortUrl $model) {
            $model->user_id = auth('web')->user()->id;
            $model->client_id = auth('web')->user()->client_id;
            $model->short_code = Str::uuid();
        });
    }

    public function shortUrlHits(){
        return $this->hasMany(ShorturlHit::class, 'short_url_id', 'id');
    }

    public function client(){
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
