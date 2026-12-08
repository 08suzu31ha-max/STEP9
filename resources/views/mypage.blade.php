@extends('app')

@section('title', 'マイページ')

@section('content')
<div class="container">
    <h1>マイページ</h1>

    <div class="d-flex mb-3">
        <a href="{{ route('create') }}" class="btn btn-success mb-3">新規投稿</a>
        <a href="{{ route('index') }}" class="ms-auto">他の人の投稿</a>
    </div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>タイトル</th>
            <th>内容</th>
            <th>画像</th>
            <th>投稿日時</th>
            <th>操作</th>
        </tr>
    </thead>

    <tbody>
        @forelse($blogs as $blog)
            <tr>
                <td>{{ $blog->id }}</td>
                <td>{{ $blog->title }}</td>
                <td>{{ $blog->content }}</td>
                <td>
                    @if($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" width="100">
                    @else
                        画像なし
                    @endif
                </td>
                <td>{{ $blog->created_at->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('detail', ['id' => $blog->id]) }}"
                       class="btn btn-primary">詳細</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">投稿はありません。</td>
            </tr>
        @endforelse
    </tbody>
</table>

</div>
@endsection