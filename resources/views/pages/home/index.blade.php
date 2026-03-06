@extends("layouts.home.app")
@section("main")
    @include("partials.navbar")
    
    <x-hero-section title="Welcome to My Blog" description="Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis natus expedita
                        veniam. Dolorem, molestiae. Adipisci sapiente a perspiciatis expedita nulla.">
                        <x-slot name="btn"> </x-slot>
                </x-hero-section>

    <x-section-component title="About">
        <div class="grid grid-cols-6 py-10">
            <div class="col-span-1">

            </div>
            <div class="col-span-4">
                <p class="text-center">Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti iusto ullam natus,
                    quo, perspiciatis officiis alias excepturi vero corrupti doloribus recusandae eligendi voluptas dolorum
                    blanditiis tempore fugit obcaecati veniam aspernatur.</p>
            </div>
            <div class="col-span-1">

            </div>
        </div>
    </x-section-component>

    <x-section-component title="Posts">
        <div class="grid grid-cols-3 gap-5">
            @forelse ($posts as $post )
                <x-card-img id="{{ $post->id }}" img="/storage/{{$post->image }}" title="{{ $post->title }}"
                description="{{ $post->description }}" />
            @empty
                <div>
                    empty
                </div>
            @endforelse
            
           
        </div>
        <div class="py-4">
            <a href="{{ route("home.posts") }}">See More</a>
        </div>
    </x-section-component>

    <x-section-component title="Contact">
        <div class="grid grid-cols-2 py-5">
            <div></div>
            <form action="" method="post">
                <x-input name="username" type="text" placeholder="Username"/>
                <x-input name="subject" type="text" placeholder="Subject"/>
                <x-input name="email" type="email" placeholder="Email"/>
                <textarea name="message" id="message" placeholder="message" class="w-full py-5 px-3 border border-slate-400 rounded mb-3"></textarea>
                <button type="submit" class="px-16 rounded py-5 bg-slate-400 text-white">Send</button>
            </form>
        </div>
    </x-section-component>

    @include("partials.footer")
@endsection