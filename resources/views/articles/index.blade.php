@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">
            <i class="bi bi-journal-text me-2"></i>Danh sách bài viết
        </h3>
        <a href="{{ route('articles.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Thêm bài viết mới
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">ID</th>
                        <th width="15%">Ảnh</th>
                        <th>Tiêu đề</th>
                        <th width="20%">Tác giả</th>
                        <th width="20%" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $a)
                    <tr>
                        <td class="fw-semibold text-muted">{{ $a->id }}</td>
                        <td>
                            @if(!empty($a->image_path))
                                <img src="{{ asset('storage/' . $a->image_path) }}" class="rounded shadow-sm" width="90" height="60" style="object-fit:cover;">
                            @else
                                <div class="text-secondary fst-italic small">Không có ảnh</div>
                            @endif
                        </td>
                        <td class="fw-medium">{{ $a->title }}</td>
                        <td>
                            <i class="bi bi-person-circle me-1 text-secondary"></i>
                            {{ $a->user ? $a->user->name : 'Không rõ' }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('articles.show', $a->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('articles.edit', $a->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('articles.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xoá bài viết này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted fst-italic">
                            <i class="bi bi-emoji-frown me-2"></i>Chưa có bài viết nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
