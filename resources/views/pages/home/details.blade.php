@extends("layouts.home.app")
@section("main")
    @include("partials.navbar")
    <x-hero-section title="Welcome to My Blog" description="Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis natus expedita
                            veniam. Dolorem, molestiae. Adipisci sapiente a perspiciatis expedita nulla.">
        
    </x-hero-section>

    <x-section-component title="">
        <div class="grid grid-cols-2 gap-2">
            <img src="{{ asset("assets/img/1.jpg") }}" alt="">
            <div>
                <h1 class="text-4xl">
                    {{ $post->title }}
                </h1>
                <hr>
                <div class="py-5">
                    <p class="italic mb-3">{{ $post->description }}</p>
                <p>
                    {{ $post->details }}
                </p>
                </div>
            </div>

        </div>
    </x-section-component>
    <x-section-component title="">
       <livewire:comment-section :post="$post"/>
       <livewire:comment-form :post="$post"/>
    </x-section-component>
    @include("partials.footer")
@endsection