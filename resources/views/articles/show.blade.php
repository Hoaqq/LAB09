@extends('layouts.app')

@section('title', $article->title ?? 'Chi tiết bài viết')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="fw-bold mb-0">{{ $article->title }}</h2>
            <div class="text-muted small mt-1">
                @if($article->user)
                    Tác giả: <strong>{{ $article->user->name }}</strong>
                @else
                    <em>Không rõ tác giả</em>
                @endif
                • {{ $article->created_at ? $article->created_at->format('d/m/Y H:i') : '' }}
            </div>
        </div>

        <div>
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left-circle"></i> Quay lại
            </a>

            @can('update', $article)
                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning me-1">
                    <i class="bi bi-pencil-square"></i> Sửa
                </a>
            @endcan

            @can('delete', $article)
                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger"><i class="bi bi-trash3"></i> Xóa</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($article->image_path)
                <div class="mb-3 text-center">
                    <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh bài viết" class="img-fluid rounded" style="max-height:420px; object-fit:cover;">
                </div>
            @endif

            <div class="mb-4">
                <p class="lead">{!! nl2br(e($article->body)) !!}</p>
            </div>

            @if(!empty($article->tags))
                <div class="mt-3">
                    @foreach(explode(',', $article->tags) as $tag)
                        <span class="badge bg-light text-dark me-1">#{{ trim($tag) }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
