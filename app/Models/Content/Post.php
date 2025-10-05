<?php

namespace App\Models\Content;


use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Post extends Model
{
 
 
    use HasFactory , SoftDeletes, Sluggable;

    protected $casts = [
        'image' => 'array',
    ];

    public function sluggable(): array{
        return[
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    protected $fillable = ['title' , 'summary', 'slug' , 'image' ,'status' , 'tags' , 'body' , 'published_at' , 'auther_id' , 'category_id' , 'commentable','author_id' ];


    public function postCategory(){
        return $this->BelongsTo(PostCategory::class , 'category_id');
    }

    public function postUser(){
        return $this->BelongsTo(User::class , 'author_id');

    }

    public function comments(){
        return $this->morphMany('App\Models\Content\Comment', 'commentable');
    }



}