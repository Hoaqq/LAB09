<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Article;
use Illuminate\Auth\Access\HandlesAuthorization;

class ArticlePolicy
{
    use HandlesAuthorization;

    /**
     * Cho phép tất cả user đã đăng nhập (kể cả admin) tạo bài viết
     */
    public function create(User $user)
    {
        return true;
    }

    /**
     * Cho phép tất cả mọi người (kể cả chưa đăng nhập) xem bài viết
     */
    public function view(?User $user, Article $article)
    {
        return true;
    }

    /**
     * Cho phép admin xem danh sách tất cả bài viết, còn user thì chỉ xem của mình
     */
    public function viewAny(?User $user)
    {
        return true;
    }

    /**
     * Chỉ admin hoặc tác giả được chỉnh sửa
     */
    public function update(User $user, Article $article)
    {
        return  $user->id === $article->user_id;
    }

    /**
     * Chỉ admin hoặc tác giả được xoá bài viết
     */
    public function delete(User $user, Article $article)
    {
        return $user->id === $article->user_id;
    }
}
