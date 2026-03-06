<?php

namespace App\Models;

use App\CommentStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        "content",
        "user_id",
        "post_id"
    ];

    protected $casts = [
        "status"=> CommentStatus::class
    ];

    public function post(){
        return $this->belongsTo(Post::class,"post_id","id");
    }


    public function user(){
        return $this->belongsTo(User::class,"user_id","id");
    }


    public function scopeApproved(Builder $builder){
        return $builder->where("status",CommentStatus::Approved);
    }
}
