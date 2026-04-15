<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">
    <div class="flex items-center justify-between">
        <flux:heading size="xl">Complaints</flux:heading>
        <flux:button variant="primary" href="{{ route('complaints.create') }}" wire:navigate icon="plus">
            New Complaint
        </flux:button>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <flux:input wire:model.live.debounce="search" placeholder="Search title or ticket..." icon="magnifying-glass" class="w-64" />

        <flux:select wire:model.live="status" placeholder="All statuses" class="w-44">
            @foreach ($this->statuses as $s)
                <flux:select.option value="{{ $s->value }}">{{ $s->label() }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="priority" placeholder="All priorities" class="w-40">
            @foreach ($this->priorities as $p)
                <flux:select.option value="{{ $p->value }}">{{ $p->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table :paginate="$this->complaints">
        <flux:table.columns>
            <flux:table.column>Ticket</flux:table.column>
            <flux:table.column>Title</flux:table.column>
            <flux:table.column>Category</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column>Priority</flux:table.column>
            <flux:table.column>Submitter</flux:table.column>
            <flux:table.column>Submitted</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->complaints as $complaint)
                <flux:table.row :key="$complaint->id">
                    <flux:table.cell class="font-mono text-sm">
                        {{ $complaint->ticket_number }}
                    </flux:table.cell>
                    <flux:table.cell class="max-w-xs truncate">
                        {{ $complaint->title }}
                    </flux:table.cell>
                    <flux:table.cell>
                        {{ $complaint->category?->name ?? '—' }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="{{ $complaint->status->color() }}" size="sm">
                            {{ $complaint->status->label() }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="{{ $complaint->priority->color() }}" size="sm" variant="pill">
                            {{ $complaint->priority->label() }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">
                        {{ $complaint->user?->name ?? '—' }}
                    </flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">
                        {{ $complaint->created_at->diffForHumans() }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            <flux:button size="sm" href="{{ route('complaints.edit', $complaint) }}" wire:navigate icon="pencil-square" variant="ghost" />
                            <flux:button size="sm" wire:click="confirmDelete({{ $complaint->id }})" icon="trash" variant="ghost" class="text-red-500" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="8" class="py-12 text-center text-zinc-400">
                        No complaints found.
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="confirm-delete" class="max-w-sm">
        <div class="space-y-4">
            <flux:heading>Delete complaint?</flux:heading>
            <flux:text>This action cannot be undone.</flux:text>
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancel</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" wire:click="delete">Delete</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
