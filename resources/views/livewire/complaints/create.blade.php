<div class="mx-auto max-w-2xl p-4">
    <div class="mb-6 flex items-center gap-3">
        <flux:button href="{{ route('complaints.index') }}" wire:navigate icon="arrow-left" variant="ghost" size="sm" />
        <flux:heading size="xl">New Complaint</flux:heading>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:select wire:model="category_id" label="Category" placeholder="Select a category" required>
            @foreach ($this->categories as $category)
                <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:error name="category_id" />

        <flux:input wire:model="title" label="Title" placeholder="Brief summary of the complaint" required />
        <flux:error name="title" />

        <flux:textarea wire:model="description" label="Description" placeholder="Describe the issue in detail..." rows="5" required />
        <flux:error name="description" />

        <flux:input wire:model="location" label="Location" placeholder="Where did this occur?" required />
        <flux:error name="location" />

        <flux:select wire:model="priority" label="Priority" required>
            @foreach ($this->priorities as $p)
                <flux:select.option value="{{ $p->value }}">{{ $p->label() }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:error name="priority" />

        <div class="flex items-center justify-end gap-3">
            <flux:button href="{{ route('complaints.index') }}" wire:navigate variant="ghost">Cancel</flux:button>
            <flux:button type="submit" variant="primary">Submit Complaint</flux:button>
        </div>
    </form>
</div>
