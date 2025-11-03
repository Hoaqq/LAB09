<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    /**
     * Hiển thị danh sách bài viết.
     */
    public function index()
    {
        // Lấy tất cả bài viết kèm thông tin tác giả
        $articles = Article::with('user')->latest()->get();

        return view('articles.index', compact('articles'));
    }

    /**
     * Form tạo bài viết mới.
     */
    public function create()
    {
        $this->authorize('create', Article::class);
        return view('articles.create');
    }

    /**
     * Lưu bài viết mới.
     */
    public function store(StoreArticleRequest $request)
    {
        $this->authorize('create', Article::class);

        $data = $request->validated();
        $data['user_id'] = auth()->id();

        // Nếu có ảnh, lưu vào storage/public/articles
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('articles', 'public');
        }

        Article::create($data);

        return redirect()->route('articles.index')
            ->with('success', '✅ Tạo bài viết thành công!');
    }

    /**
     * Hiển thị chi tiết bài viết.
     */
    public function show(Article $article)
    {
        $article->load('user');
        return view('articles.show', compact('article'));
    }

    /**
     * Form chỉnh sửa bài viết.
     */
    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        return view('articles.edit', compact('article'));
    }

    /**
     * Cập nhật bài viết.
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        $this->authorize('update', $article);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Xoá ảnh cũ nếu có
            if ($article->image_path && Storage::disk('public')->exists($article->image_path)) {
                Storage::disk('public')->delete($article->image_path);
            }

            $data['image_path'] = $request->file('image')->store('articles', 'public');
        }

        $article->update($data);

        return redirect()->route('articles.index')
            ->with('success', '📝 Cập nhật bài viết thành công!');
    }

    /**
     * Xóa bài viết.
     */
    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        if ($article->image_path && Storage::disk('public')->exists($article->image_path)) {
            Storage::disk('public')->delete($article->image_path);
        }

        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', '🗑️ Đã xoá bài viết thành công!');
    }
}
