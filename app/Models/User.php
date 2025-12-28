<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'client_id',
        'created_by'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(User $model) {
            $model->created_by = auth('web')->user()->id;
        });
    }

    public function createdBy(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function getIsSuperAdminAttribute()
    {
        return $this->role === 'super_admin';
    }

    public function getIsAdminAttribute()
    {
        return $this->role === 'admin';
    }

    public function getIsMemberAttribute()
    {
        return $this->role === 'member';
    }

    public function client(){
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }

    public function shortUrls(){
        return $this->hasMany(ShortUrl::class, 'user_id', 'id');
    }

    public function shortUrlHits(){
        return $this->hasMany(ShorturlHit::class, 'user_id', 'id');
    }
}
