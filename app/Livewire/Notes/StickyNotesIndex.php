<?php

namespace App\Livewire\Notes;

use App\Models\StickyNote;
use Livewire\Component;

class StickyNotesIndex extends Component
{
    public $notes;
    public $search = '';
    public $showCreateModal = false;
    public $showEditModal = false;
    public $isEditing = false;
    public $editingNoteId = null;
    public $title = '';
    public $content = '';
    public $color_hex = '#FFFF99';
    public $is_pinned = false;

    protected $rules = [
        'title' => 'nullable|string|max:255',
        'content' => 'required|string',
        'color_hex' => 'required|string|regex:/^#[a-fA-F0-9]{6}$/',
        'is_pinned' => 'boolean',
    ];

    public function mount()
    {
        $this->loadNotes();
    }

    public function loadNotes()
    {
        $query = StickyNote::where('user_id', auth()->id());

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        $this->notes = $query->orderBy('is_pinned', 'desc')
                             ->orderBy('created_at', 'desc')
                             ->get();
    }

    public function updatedSearch()
    {
        $this->loadNotes();
    }

    public function createNote()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function storeNote()
    {
        $this->validate();

        StickyNote::create([
            'user_id' => auth()->id(),
            'title' => $this->title,
            'content' => $this->content,
            'color_hex' => $this->color_hex,
            'is_pinned' => $this->is_pinned,
        ]);

        $this->resetForm();
        $this->showCreateModal = false;
        $this->loadNotes();
    }

    public function editNote($id)
    {
        $note = StickyNote::findOrFail($id);

        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $this->editingNoteId = $id;
        $this->title = $note->title;
        $this->content = $note->content;
        $this->color_hex = $note->color_hex;
        $this->is_pinned = $note->is_pinned;
        $this->showEditModal = true;
    }

    public function updateNote()
    {
        $this->validate();

        $note = StickyNote::findOrFail($this->editingNoteId);

        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $note->update([
            'title' => $this->title,
            'content' => $this->content,
            'color_hex' => $this->color_hex,
            'is_pinned' => $this->is_pinned,
        ]);

        $this->resetForm();
        $this->showEditModal = false;
        $this->loadNotes();
    }

    public function softDeleteNote($id)
    {
        $note = StickyNote::findOrFail($id);

        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $note->delete();
        $this->loadNotes();
    }

    public function togglePin($id)
    {
        $note = StickyNote::findOrFail($id);

        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $note->update(['is_pinned' => !$note->is_pinned]);
        $this->loadNotes();
    }

    private function resetForm()
    {
        $this->title = '';
        $this->content = '';
        $this->color_hex = '#FFFF99';
        $this->is_pinned = false;
        $this->editingNoteId = null;
    }

    public function render()
    {
        return view('livewire.notes.sticky-notes-index');
    }
}
