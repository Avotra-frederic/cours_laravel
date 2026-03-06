@extends("layouts.home.app")
@section("main")
    @include("partials.navbar")
    <x-hero-section title="Welcome to My Blog" description="Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis natus expedita
                                    veniam. Dolorem, molestiae. Adipisci sapiente a perspiciatis expedita nulla.">
    </x-hero-section>
    <x-section-component title="Notification {{ auth()->user()->unreadNotifications->count() }}">
        <a href="{{ route("notification.markAllAsRead") }}">Tout marquer comm lus</a>
        <div class="grid grid-cols-1">
            @forelse (auth()->user()->notifications as $notification)
                <div class="p-3 rounded shadow-2xl bg-gray-100 my-2 flex items-center justify-between">
                    <div>
                        <h1 class="text-xl capitalize font-bold">
                            {{ $notification->data["title"] }}
                        </h1>
                        <p>
                            {{ $notification->data["message"] }}
                        </p>


                        
                    </div>
                    @if (!$notification->read_at)
                        <a href="{{ route("notification.markAsRead",["id"=>$notification->id]) }}">Marquer comme lu</a>
                    @endif
                </div>
            @empty
                <h2>Aucun notification</h2>
            @endforelse
        </div>
        <div>

        </div>
    </x-section-component>


    @include("partials.footer")
@endsection