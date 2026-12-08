
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブログ詳細</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSRFトークンをJavaScriptで使用するためのメタタグ -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Font Awesomeの読み込み -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<!-- 外部JavaScriptファイルの読み込み -->
<script src="{{ asset('js/like.js') }}" defer></script>
</head>

<body>

    <!-- ヘッダー -->
    <header class="d-flex flex-wrap justify-content-center py-3 mb-4 bg-primary-subtle">
        <h3>TNGブログ</h3>
    </header>

    <!-- メインコンテンツ -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">

                <h3>ブログ詳細</h3>

                <h5>{{ $blog->title }}</h5>

                <p>投稿者：{{ $blog->user->name }}</p>

                <p>{{ $blog->content }}</p>

                @if($blog->image)
                    <img
                        src="{{ asset('storage/' . $blog->image) }}"
                        alt="{{ $blog->title }}"
                        class="img-fluid mb-2"
                        style="max-width: 300px; height: auto;"
                    >
                @endif

                <p>{{ $blog->created_at->format('Y-m-d') }}</p>

              
@auth
<div class="my-3">
    <button
        id="like-button"
        class="btn btn-outline-danger"
        data-blog-id="{{ $blog->id }}"
        data-liked="{{ $blog->likedBy(auth()->user()) ? 'true' : 'false' }}"
    >
        <i class="{{ $blog->likedBy(auth()->user()) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
        <span id="likes-count">{{ $blog->likes()->count() }}</span>
    </button>
</div>
@else
<p>
    <a href="{{ route('login') }}">ログイン</a>すると、いいねできます。
</p>
@endauth


                <a href="{{ route('edit', $blog->id) }}"
                   class="btn btn-primary">更新する</a>

                <a href="{{ route('index') }}"
                   class="btn btn-secondary">一覧に戻る</a>

            </div>
        </div>
    </div>

    <!-- フッター -->
    <footer class="d-flex flex-wrap justify-content-center py-3 mt-5 bg-primary-subtle">
        <p>© 2024 All Rights Reserved.</p>
    </footer>

</body>
</html>
