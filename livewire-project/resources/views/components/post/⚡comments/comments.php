<?php

use Livewire\Component;
use App\Models\Comment;
use Livewire\Attributes\Validate;

new class extends Component
{
    public $postId;

    #[Validate('required|min:3')]
    public $body = '';

    #[Validate('required|min:3')]
    public $userName = '';

    public function mount($postId)
    {
        $this->postId = $postId;
    }

    public function save()
    {
        $this->validate();

        Comment::create([
            'post_id' => $this->postId,
            'user_name' => $this->userName,
            'body' => $this->body,
        ]);

        $this->reset(['body', 'userName']);
        $this->dispatch('comment-added');
    }

    public function with()
    {
        return [
            'comments' => Comment::where('post_id', $this->postId)->latest()->get(),
        ];
    }
};