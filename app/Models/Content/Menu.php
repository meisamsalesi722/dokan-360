<?php

namespace App\Models\Content;


use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Menu extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = ['name' , 'url' , 'parent_id' , 'status'];

    public function parent(){
        return $this->BelongsTo($this,'parent_id')->with('parent');
    }
    public function children(){
        return $this->hasMany($this,'parent_id')->with('children');
    }
        
}
