<?php

use Livewire\Component;
use App\Models\Post;
new class extends Component {
    public $content;
    public Post $post;
    public function mount(Post $post)
    {
        $this->post = $post;
    }
    public function addComment(){
        $this->validate([
            "content"=>"required"
        ]);

        $this->post->comments()->create([
            "content"=>$this->content,
            "user_id"=>Auth::user()->id
        ]);

        $this->dispatch("addComment");

        $this->reset("content");
    }
};
?>

<div>
    <form wire:submit.prevent="addComment">
        <div>
            <textarea name="content" id="" wire:model="content"></textarea>
            <button type="submit">Envoyer</button>
        </div>
    </form>
</div>