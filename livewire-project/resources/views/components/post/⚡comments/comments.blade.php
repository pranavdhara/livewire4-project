<div class="mt-8 space-y-6">
    <h3 class="text-xl font-bold text-slate-900 flex items-center">
        <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        Comments ({{ count($comments) }})
    </h3>

    {{-- Comment Form --}}
    <form wire:submit="save" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 space-y-4">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Your Name</label>
                <input 
                    wire:model="userName" 
                    type="text" 
                    placeholder="Enter your name" 
                    class="block w-full px-4 py-2 border-none bg-slate-50 rounded-xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition-all text-sm"
                >
                @error('userName') <span class="text-xs text-rose-500 mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Your Comment</label>
                <textarea 
                    wire:model="body" 
                    rows="3" 
                    placeholder="Share your thoughts..." 
                    class="block w-full px-4 py-2 border-none bg-slate-50 rounded-xl ring-1 ring-slate-200 focus:ring-2 focus:ring-indigo-500 transition-all text-sm"
                ></textarea>
                @error('body') <span class="text-xs text-rose-500 mt-1">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                Post Comment
            </button>
        </div>
    </form>

    {{-- Comments List --}}
    <div class="space-y-4">
        @forelse ($comments as $comment)
            <div wire:key="{{ $comment->id }}" class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex space-x-4">
                <div class="h-10 w-10 flex-shrink-0 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold">
                    {{ substr($comment->user_name, 0, 1) }}
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-bold text-slate-900">{{ $comment->user_name }}</h4>
                        <span class="text-xs text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        {{ $comment->body }}
                    </p>
                </div>
            </div>
        @empty
            <div class="text-center py-8 bg-slate-50/50 rounded-2xl border border-dashed border-slate-200">
                <p class="text-sm text-slate-500">No comments yet. Be the first to share your thoughts!</p>
            </div>
        @endforelse
    </div>
</div>