<?php

namespace App\Http\Controllers;

use App\Events\PostCreated;
use App\Http\Requests\Post\StorePostRequest;
use App\Models\Post;
use App\Models\Scopes\ActiveScope;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{

    use AuthorizesRequests;
   
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize("viewAny",Post::class);
        $posts = Post::withoutGlobalScope(ActiveScope::class)->get();
        return view("pages.admin.posts.index",compact("posts"));
        // return $posts;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("pages.admin.posts.post");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $request->validated();


        if($request->hasFile("file")){
            
            $filename = uniqid('article_',true).".".$request->file("file")->getClientOriginalExtension();

            $path = $request->file("file")->storeAs("/upload",$filename,"public");
        }


        $post = new Post();
        $post->title = $request->title;
        $post->description = $request->description;
        $post->details = $request->details;
        $post->image = $path;
        $post->save();

        event(new PostCreated($post));

        return redirect()->back()->with("success","Enregistrement effectué!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view("pages.admin.posts.show", compact("post"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view("pages.admin.posts.edit", compact("post"));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $post->title = $request->title;
        $post->description = $request->description;
        $post->details = $request->details;
        if($request->hasFile("file")){
            if($post->image){
                Storage::disk("public")->delete($post->image);
            }
            $filename = uniqid('article_',true).".".$request->file("file")->getClientOriginalExtension();
            $path = $request->file("file")->storeAs("/upload",$filename,"public");
            $post->image = $path;
        }
        $post->save();

        return redirect()->route("admin.post.index")->with("success","Modification enregister");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {

        $this->authorize("delete",$post);
        if($post->image){
                Storage::disk("public")->delete($post->image);
            }
        $post->delete();
        return redirect()->back()->with("success","Supression effectué!");
    }
}
