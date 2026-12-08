<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Like;
use App\Http\Controllers\LikeController;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'image', 'user_id'];

// ユーザーとのリレーションを定義
public function user()
{
    return $this->belongsTo(User::class);
}

// いいねとのリレーションを定義
public function likes()
{
    // 1つのブログに対して、いいねは複数
    return $this->hasMany(Like::class);
}

// 特定のユーザーがこのブログにいいねしているか確認
public function likedBy(User $user)
{
    return $this->likes()->where('user_id', $user->id)->exists();
}

public function getOtherBlog($user_id)
{
    // ログインユーザー以外のブログと投稿者情報を取得
    $blogs = Blog::where('user_id', '!=', $user_id)
        ->with('user')
        ->get();

    return $blogs;
}
// 自分のブログを取得
public function getOwnBlog($user_id)
{
    return $this->where('user_id', $user_id)->get();
}
}