<div class="max-w-6xl mx-auto p-6 bg-slate-50/50">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
        <div class="p-6 md:p-8 border-b border-slate-100 bg-slate-50/80">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                Create New Post
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Fill in the details below to publish a new blog post.
            </p>
        </div>

        <div class="p-6 md:p-8">
            @if (session()->has('success'))
                <div class="mb-6 rounded-xl bg-emerald-50 p-4 border border-emerald-100 flex items-start">
                    <svg class="h-5 w-5 text-emerald-400 mt-0.5 mr-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-emerald-800">Success</h3>
                        <div class="mt-1 text-sm text-emerald-700">
                            {{ session('success') }}
                        </div>
                    </div>
                </div>
            @endif

            <form wire:submit="save" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    {{-- Title Input --}}
                    <div class="col-span-1 md:col-span-2">
                        <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Post Title</label>
                        <input 
                            wire:model.live.debounce.500ms="title" 
                            type="text" 
                            id="title" 
                            class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-4 py-2.5 transition-colors @error('title') border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500 @enderror"
                            placeholder="e.g., The Future of Artificial Intelligence"
                        >
                        @error('title') <span class="mt-1 block text-sm text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    {{-- Slug Input --}}
                    <div>
                        <label for="slug" class="block text-sm font-medium text-slate-700 mb-1">Slug</label>
                        <input 
                            wire:model="slug" 
                            type="text" 
                            id="slug" 
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-4 py-2.5 transition-colors @error('slug') border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500 @enderror"
                            placeholder="the-future-of-artificial-intelligence"
                        >
                        @error('slug') <span class="mt-1 block text-sm text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    {{-- Status Select --}}
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                        <select 
                            wire:model="status" 
                            id="status" 
                            class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-4 py-2.5 transition-colors @error('status') border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500 @enderror"
                        >
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="archived">Archived</option>
                        </select>
                        @error('status') <span class="mt-1 block text-sm text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    {{-- Content Textarea --}}
                    <div class="col-span-1 md:col-span-2">
                        <label for="content" class="block text-sm font-medium text-slate-700 mb-1">Content</label>
                        <textarea 
                            wire:model="content" 
                            id="content" 
                            rows="6" 
                            class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-4 py-2.5 transition-colors @error('content') border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500 @enderror"
                            placeholder="Write your post content here..."
                        ></textarea>
                        @error('content') <span class="mt-1 block text-sm text-rose-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="pt-4 flex items-center justify-end border-t border-slate-100 gap-3">
                    <button type="button" wire:click="$dispatch('close-create')" class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-xl shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-xl shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Create Post
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>