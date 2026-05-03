<?php

use Livewire\Component;
use App\Models\Post;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public $search = '';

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
                ->latest()
                ->paginate(10),
        ];
    }
};