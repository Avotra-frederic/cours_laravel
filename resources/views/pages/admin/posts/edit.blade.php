@extends('layouts.home.app')
@section("main")
 <section class="h-dvh">
    <div class="container mx-auto h-full flex flex-col items-center justify-center ">
        <h1 class="text-4xl mb-4 font-bold">Update</h1>
        @if (session("success"))
            <div class="w-full px-3 py-5 bg-green-100">
                <strong>
                    {{ session("success") }}
                </strong>
            </div>
        @endif
        <form action="{{ route("admin.post.update",["post"=>$post]) }}" method="post" enctype="multipart/form-data">
            @method("PUT")
            @csrf
            <x-input name="title" type="text" id="text" placeholder="Titre de l'article" value="{{ $post->title }}" />
            @error("title")
                <div>
                    <strong class="text-red-600">{{ $message }}</strong>
                </div>
            @enderror
            <x-input name="description" type="text" id="description" value="{{ $post->description }}" placeholder="description" />
            @error("description")
                 <div>
                    <strong class="text-red-600">{{ $message }}</strong>
                </div>
            @enderror
            <x-input type="file" name="file" id="file" placeholder="Image"/>
            @error("file")
                <div>
                    <strong class="text-red-600">{{ $message }}</strong>
                </div>
            @enderror
            <textarea name="details" id="details" placeholder="Details" class="w-full py-5 px-3 border border-slate-400 rounded mb-3">
                {{ $post->details }}
            </textarea>
            @error("details")
                 <div>
                    <strong class="text-red-600">{{ $message }}</strong>
                </div>
            @enderror
            <button type="submit" class="bg-slate-400 px-14 py-4 rounded shadow-2xl shadow-blue-400 text-white">Update</button>
        </form>

    </div>
 </section>
@endsection