<div class="p-3 shadow shadow-slate-200 rounded ">
    <img src="{{ $img }}" alt="">
    <div class="py-5">
        <h1 class="text-4xl">{{ $title }}</h1>
        <p>
            {{ $description }}
        </p>
        <div class="py-3">
            <a href="{{ route("home.details",["id"=>$id]) }}">See more</a>
        </div>
    </div>
</div>