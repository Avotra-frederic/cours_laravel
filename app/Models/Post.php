<?php

namespace App\Models;

use App\CommentStatus;
use App\Models\Comment;
use App\Models\Scopes\ActiveScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    
    protected $fillable = [
        "title",
        "description",
        "details",
        "image",
        "status"
    ];

    public function comments(){
        return $this->hasMany(Comment::class,"post_id","id");
    }

    public function scopePublished(Builder $query){
        return $query->where("status","published");
    }

    // protected static function booted()
    // {
    //     static::addGlobalScope(new ActiveScope());
    // }

    public function scopeWithCommentApproved(Builder $builder){
        return $builder->whereHas("comments",function($query){
            $query->approved();
        });
    }
}
