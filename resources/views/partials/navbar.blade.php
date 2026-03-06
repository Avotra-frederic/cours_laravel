<nav class=" py-10 fixed top-0 left-0 w-full" id="navbar">
    <div class="container mx-auto flex justify-between items-center ">
        <a href="">Logo</a>
        <div class="flex items-center gap-5">
            <a href="{{ route("home.index") }}">Home</a>
            <a href="">About</a>
            <a href="">Post</a>
            <a href="">Contact</a>
        </div>
        <div class="flex items-center gap-5">
            @auth
                <a href="{{ route("admin.post.create") }}">Post</a>
                <a href="{{ route("admin.post.index") }}">list article</a>
                <a href="{{ route("home.notification") }}">Mes notification</a>
                <a href="{{ route("auth.logout") }}">logout</a>
            @else
                <a href="{{ route("auth.register") }}"
                    class="bg-slate-400 px-4 py-3 rounded-full text-white shadow-2xl shadow-blue-400">Join Now</a>
                <a href="{{ route("auth.login") }}">Login</a>
            @endauth



        </div>
    </div>
</nav>
@push("script")
    <script src="{{ asset("assets/js/index.js") }}"></script>
@endpush