<?php

use Livewire\Component;
use App\Models\Post;
use Livewire\Attributes\Validate;

new class extends Component
{
    #[Validate('required|min:3')]
    public $title = '';

    #[Validate('required|unique:posts,slug')]
    public $slug = '';

    #[Validate('required|in:published,draft,archived')]
    public $status = 'draft';

    #[Validate('nullable|string')]
    public $content = '';

    public function updatedTitle($value)
    {
        $this->slug = \Illuminate\Support\Str::slug($value);
    }

    public function save()
    {
        $validated = $this->validate();

        Post::create($validated);

        $this->reset(['title', 'slug', 'status', 'content']);
        
        $this->dispatch('post-created');
        session()->flash('success', 'Post created successfully!');
    }
};