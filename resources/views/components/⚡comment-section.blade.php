<?php

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
new class extends Component {
    public $comments = [];
    public Post $post;


    protected $listeners=[
        "addComment"=>"loadComments"
    ];



    public function mount(Post $post)
    {
        $this->post = $post;
        $this->loadComments();
    }

    public function loadComments()
    {
        $this->comments = $this->post->comments;
    }

   
};
?>

<div>
    @forelse ($comments as $key => $comment)
        <div>
            <h1>
                {{ $comment->user->name }}
            </h1>
            <p>
                {{ $comment->content }}
            </p>
        </div>
        <hr>
    @empty

    @endforelse

    
</div>