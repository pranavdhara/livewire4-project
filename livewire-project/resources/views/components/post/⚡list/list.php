<?php

use Livewire\Component;
use App\Models\Post;
use Livewire\WithPagination;

use Livewire\Attributes\On;

new class extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedPostId = null;

    #[On('comment-added')]
    public function refresh() {}

    public function toggleComments($id)
    {
        if ($this->selectedPostId === $id) {
            $this->selectedPostId = null;
        } else {
            $this->selectedPostId = $id;
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[\Livewire\Attributes\On('post-created')]
    public function refreshList()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        Post::find($id)?->delete();
    }

    public function with()
    {
        return [
            'posts' => Post::query()
                ->when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%"))
                ->withCount('comments')
                ->latest()
                ->paginate(10),
        ];
    }
};