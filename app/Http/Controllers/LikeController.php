<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    // いいねを追加する処理
    public function likeBlog(Request $request, Blog $blog)
    {
        // 現在ログインしているユーザーを取得
        $user = Auth::user();

        // すでにいいねしているか確認
        if (!$blog->likedBy($user)) {

            // いいねしていなければlikesテーブルに登録
            Like::create([
                'blog_id' => $blog->id,
                'user_id' => $user->id,
            ]);
        }

        // 現在のいいね数を返す
        return response()->json([
            'likes_count' => $blog->likes()->count(),
        ]);
    }
        // ②いいねを削除する処理
    public function unlikeBlog(Request $request, Blog $blog)
    {
        // 現在ログインしているユーザーを取得
        $user = Auth::user();

        // ユーザーがこのブログに「いいね」しているか確認
        if ($blog->likedBy($user)) {

            // いいねしていれば、likesテーブルからそのレコードを削除
            Like::where('blog_id', $blog->id)
                ->where('user_id', $user->id)
                ->delete();
        }

        // そのブログに対する現在の「いいね」数を返す
        return response()->json([
            'likes_count' => $blog->likes()->count(),
        ]);
    }
}