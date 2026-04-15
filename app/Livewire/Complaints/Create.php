<?php

namespace App\Livewire\Complaints;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Category;
use App\Models\Complaint;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('New Complaint')]
class Create extends Component
{
    public int $category_id = 0;

    public string $title = '';

    public string $description = '';

    public string $location = '';

    public string $priority = 'medium';

    public function save(): void
    {
        $validated = $this->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:500'],
            'priority' => ['required', 'in:low,medium,high,critical'],
        ]);

        Complaint::create([
            ...$validated,
            'user_id' => Auth::id(),
            'status' => ComplaintStatus::Pending->value,
        ]);

        Flux::toast(variant: 'success', text: 'Complaint submitted successfully.');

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

    public function render()
    {
        return view('livewire.complaints.create');
    }
}
