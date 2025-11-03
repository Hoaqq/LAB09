<nav>
    <ul>
        <li><a href="{{ route('home') }}">Trang chủ</a></li>
        <li><a href="{{ route('articles.index') }}">Bài viết</a></li>

        @auth
            @can('admin')
                <li><a href="{{ route('admin.dashboard') }}">Trang quản trị</a></li>
            @endcan

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Đăng xuất ({{ Auth::user()->name }})</button>
                </form>
            </li>
        @endauth

        @guest
            <li><a href="{{ route('login') }}">Đăng nhập</a></li>
            <li><a href="{{ route('register') }}">Đăng ký</a></li>
        @endguest
    </ul>
</nav>
