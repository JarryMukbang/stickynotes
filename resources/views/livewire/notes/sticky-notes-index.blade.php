<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search Bar -->
        <div class="mb-6">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search notes..."
                   class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
        </div>

        <!-- Add Note Button -->
        <div class="mb-6">
            <button wire:click="createNote" class="inline-flex items-center px-4 py-2 bg-teal-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-teal-700 focus:bg-teal-700 active:bg-teal-900 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition ease-in-out duration-150">
                ➕ Add Note
            </button>
        </div>

        <!-- Notes Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($notes as $note)
                <div class="rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200 p-4 min-h-[200px] flex flex-col"
                     style="background-color: {{ $note->color_hex }};">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-semibold text-gray-800 text-sm">{{ $note->title ?: 'Untitled' }}</h3>
                        <div class="flex space-x-1">
                            <button wire:click="togglePin({{ $note->id }})" class="text-gray-600 hover:text-gray-800">
                                @if($note->is_pinned)
                                    📌
                                @else
                                    📍
                                @endif
                            </button>
                            <button wire:click="editNote({{ $note->id }})" class="text-gray-600 hover:text-gray-800">✏️</button>
                            <button wire:click="softDeleteNote({{ $note->id }})" class="text-gray-600 hover:text-gray-800"
                                    onclick="return confirm('Are you sure you want to delete this note?')">🗑️</button>
                        </div>
                    </div>
                    <div class="flex-1 text-gray-700 text-sm leading-relaxed overflow-hidden">
                        {{ Str::limit(strip_tags($note->content), 150) }}
                    </div>
                </div>
            @endforeach
        </div>

        @if($notes->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500">No notes found. Create your first note!</p>
            </div>
        @endif
    </div>

    <!-- Create Modal -->
    @if($showCreateModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="create-modal">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Create New Note</h3>
                    <form wire:submit="storeNote">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Title (optional)</label>
                            <input type="text" wire:model="title" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Content</label>
                            <textarea wire:model="content" rows="6" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                            <div class="flex space-x-2">
                                @foreach(['#FFFF99', '#FF9999', '#99FF99', '#9999FF', '#FF99FF', '#99FFFF'] as $color)
                                    <button type="button" wire:click="$set('color_hex', '{{ $color }}')" class="w-8 h-8 rounded-full border-2 {{ $color_hex === $color ? 'border-gray-800' : 'border-gray-300' }}" style="background-color: {{ $color }};"></button>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="is_pinned" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500">
                                <span class="ml-2 text-sm text-gray-700">Pin this note</span>
                            </label>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" wire:click="$set('showCreateModal', false)" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Edit Modal -->
    @if($showEditModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="edit-modal">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Note</h3>
                    <form wire:submit="updateNote">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Title (optional)</label>
                            <input type="text" wire:model="title" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Content</label>
                            <textarea wire:model="content" rows="6" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                            <div class="flex space-x-2">
                                @foreach(['#FFFF99', '#FF9999', '#99FF99', '#9999FF', '#FF99FF', '#99FFFF'] as $color)
                                    <button type="button" wire:click="$set('color_hex', '{{ $color }}')" class="w-8 h-8 rounded-full border-2 {{ $color_hex === $color ? 'border-gray-800' : 'border-gray-300' }}" style="background-color: {{ $color }};"></button>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="is_pinned" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500">
                                <span class="ml-2 text-sm text-gray-700">Pin this note</span>
                            </label>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" wire:click="$set('showEditModal', false)" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
