@extends("layouts.home.app")
@section("main")
    @includeIf("partials.navbar")
    <section class="py-36">
        <div>
            <h1 class="text-center text-7xl font-bold">
                Welcome back {{ auth()->user()->name }}
            </h1>
        </div>
    </section>
    <x-section-component title="List d'article">
        @if (session("success"))
            <div class="w-full px-3 py-5 bg-green-100">
                <strong>
                    {{ session("success") }}
                </strong>
            </div>
        @endif
        <table class="min-w-full border min-h-fit">
            <thead>
                <tr>
                    <th>#</th>
                    <th>title</th>
                    <th>Is active</th>
                    <th>decription</th>

                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $key => $post)
                    <tr>
                        <th scope="row">{{ $key + 1 }}</th>
                        <td>
                            {{ $post->title }}
                        </td>
                        <td>
                            {{ $post->is_active }}
                        </td>
                        <td> {{ $post->description }}</td>
                        <td>
                            <a href="{{ route("admin.post.show", ["post" => $post]) }}" class="px-3 py-2">Show</a>
                            <a href="{{ route("admin.post.edit", ["post" => $post]) }}" class="px-3 py-2">Edit</a>
                            @can("delete", $post)
                                <form action="{{ route("admin.post.destroy", ["post" => $post]) }}" method="post">
                                    @csrf
                                    @method("DELETE")
                                    <button type="submit" class="bg-slate-500 px-2 py-2">delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <span>no entries</span>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-section-component>
@endsection