<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'created_by'
    ];

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(Client $model) {
            $model->created_by = auth('web')->user()->id;
        });
    }

    public function createdBy(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function users(){
        return $this->hasMany(User::class, 'client_id', 'id');
    }

    public function shortUrls(){
        return $this->hasMany(ShortUrl::class, 'client_id', 'id');
    }

    public function shortUrlHits(){
        return $this->hasMany(ShorturlHit::class, 'client_id', 'id');
    }
}
