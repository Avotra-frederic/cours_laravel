@extends("layouts.home.app")
@section("main")
    @include("partials.navbar")
    <x-hero-section title="Welcome to My Blog" description="Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis natus expedita
                                veniam. Dolorem, molestiae. Adipisci sapiente a perspiciatis expedita nulla.">
    </x-hero-section>
    <x-section-component title="All Posts">
        <div class="grid grid-cols-3">
            @forelse ($posts as $key => $post)
                <x-card-img id="{{ $post->id }}" img="/storage/{{$post->image }}" title="{{ $post->title }}"
                    description="{{ $post->description }}" />
            @empty
                <div>
                    Aucun articles
                </div>
            @endforelse
        </div>
        <div>
            {{ $posts->links() }}
        </div>
    </x-section-component>


    @include("partials.footer")
@endsection