@extends("layouts.home.app")
@section("main")
 <section class="h-dvh">
    <div class="container mx-auto h-full flex flex-col items-center justify-center ">
        <h1 class="text-4xl mb-4 font-bold">Welcome back</h1>
        <form action="{{ route("auth.auth") }}" method="post">
            @csrf
            <x-input name="email" type="email" id="email" placeholder="votre email" />
            @error("email")
                <span class="text-red-400">{{ $message }}</span>
            @enderror
            <x-input name="password" type="password" placeholder="Votre mots de passe"/>
            <button type="submit" class="bg-slate-400 px-14 py-4 rounded shadow-2xl shadow-blue-400 text-white">Login</button>
        </form>
    </div>
 </section>
@endsection