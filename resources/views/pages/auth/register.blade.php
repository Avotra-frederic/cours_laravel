@extends("layouts.home.app")
@section("main")
 <section class="h-dvh">
    <div class="container mx-auto h-full flex flex-col items-center justify-center ">
        <h1 class="text-4xl mb-4 font-bold">Join Now</h1>
        <form action="{{ route("auth.create.user") }}" method="post">
            @csrf
            <x-input name="username" type="text" id="text" placeholder="votre nom d'utilisateur" />
            @error("username")
                <div>
                    <strong class="text-red-600">{{ $message }}</strong>
                </div>
            @enderror
            <x-input name="email" type="email" id="email" placeholder="votre email" />
            @error("email")
                 <div>
                    <strong class="text-red-600">{{ $message }}</strong>
                </div>
            @enderror
            <x-input name="password" type="password" placeholder="Votre mots de passe"/>
            @error("password")
                 <div>
                    <strong class="text-red-600">{{ $message }}</strong>
                </div>
            @enderror
            <button type="submit" class="bg-slate-400 px-14 py-4 rounded shadow-2xl shadow-blue-400 text-white">Join</button>
        </form>

        {{-- @if ($errors->any())
            <div>
                @foreach ($errors->all() as $error )
                    <span>
                        {{ $error }}
                    </span>
                @endforeach
            </div>
        @endif --}}
    </div>
 </section>
@endsection