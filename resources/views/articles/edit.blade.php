@extends('layouts.app')

@section('title', 'Sửa bài viết')

@push('styles')
<style>
    .btn-primary { background: #6ecd58ff; color: #fff; }
    .btn-danger { background: #dc3545; color: #fff; }
    .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }
    .form-group { margin-bottom: 12px; }
    .preview-img { max-width: 250px; display: block; margin-top: 10px; border-radius: 8px; }
</style>
@endpush

@section('content')
    <h2>Sửa bài viết #{{ $article['id'] }}</h2>

    {{-- Form cần enctype để upload ảnh --}}
    <form action="{{ route('articles.update', $article['id']) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Tiêu đề --}}
        <x-input name="title" label="Tiêu đề" :value="old('title', $article['title'])" />
        @error('title')
            <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
        @enderror

        {{-- Nội dung --}}
        <div class="form-group">
            <label for="body">Nội dung</label>
            <textarea name="body" id="body" rows="6" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">{{ old('body', $article['body']) }}</textarea>
            @error('body')
                <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
            @enderror
        </div>

        {{-- Ảnh minh hoạ --}}
        <div class="form-group">
            <label for="image">Ảnh minh hoạ (tuỳ chọn)</label>
            <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png" style="display:block;margin-top:5px;">
            @error('image')
                <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
            @enderror

            {{-- Hiển thị ảnh hiện tại nếu có --}}
            @if(!empty($article['image_path']))
                <div style="margin-top:10px;">
                    <p>Ảnh hiện tại:</p>
                    <img src="{{ asset('storage/' . $article['image_path']) }}" alt="Ảnh hiện tại" class="preview-img">
                </div>
            @endif
        </div>

          <x-button type="submit" variant="primary" style="margin-top:10px">Cập nhật</x-button>
        
    </form>
@endsection
