<?php

namespace App\Livewire\Complaints;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Category;
use App\Models\Complaint;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit Complaint')]
class Edit extends Component
{
    public Complaint $complaint;

    public int $category_id;

    public string $title;

    public string $description;

    public string $location;

    public string $priority;

    public string $status;

    public ?int $assigned_officer_id;

    public function mount(Complaint $complaint): void
    {
        $this->complaint = $complaint;
        $this->category_id = $complaint->category_id;
        $this->title = $complaint->title;
        $this->description = $complaint->description;
        $this->location = $complaint->location;
        $this->priority = $complaint->priority->value;
        $this->status = $complaint->status->value;
        $this->assigned_officer_id = $complaint->assigned_officer_id;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:500'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:pending,in_progress,resolved,rejected,closed'],
            'assigned_officer_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $resolved_at = $this->complaint->resolved_at;
        if ($validated['status'] === ComplaintStatus::Resolved->value && ! $resolved_at) {
            $resolved_at = now();
        }

        $this->complaint->update([
            ...$validated,
            'resolved_at' => $resolved_at,
        ]);

        Flux::toast(variant: 'success', text: 'Complaint updated.');

        $this->redirectRoute('complaints.index', navigate: true);
    }

    #[Computed]
    public function categories()
    {
        return Category::where('is_active', true)->orderBy('name')->get();
    }

    #[Computed]
    public function priorities(): array
    {
        return ComplaintPriority::cases();
    }

    #[Computed]
    public function statuses(): array
    {
        return ComplaintStatus::cases();
    }

    public function render()
    {
        return view('livewire.complaints.edit');
    }
}
