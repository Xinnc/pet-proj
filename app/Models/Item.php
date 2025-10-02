<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'year',
        'description',
        'genre_id',
        'status'
    ];

    protected $casts = [
        'status' => 'string'
    ];

    public function scopePending($query){
        return $query->where('status', 'pending');
    }
    public function scopeAccepted($query){
        return $query->where('status', 'accepted');
    }
    public function rejected($query){
        return $query->where('status', 'rejected');
    }

    public function genre(){
        return $this->belongsTo(Genre::class);
    }

    public function reviews(){
        return $this->hasMany(Review::class);
    }

}
