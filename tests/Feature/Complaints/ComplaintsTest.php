<?php

use App\Enums\ComplaintStatus;
use App\Livewire\Complaints\Create;
use App\Livewire\Complaints\Edit;
use App\Livewire\Complaints\Index;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Livewire\Livewire;

// Index

test('guests are redirected from complaints index', function () {
    $this->get(route('complaints.index'))->assertRedirect(route('login'));
});

test('authenticated users can view complaints index', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('complaints.index'))->assertOk();
});

test('complaints index lists complaints', function () {
    $user = User::factory()->create();
    $complaint = Complaint::factory()->for($user)->create();

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->assertSee($complaint->ticket_number)
        ->assertSee($complaint->title);
});

test('complaints index can be searched by title', function () {
    $user = User::factory()->create();
    $match = Complaint::factory()->for($user)->create(['title' => 'Road pothole near school']);
    $other = Complaint::factory()->for($user)->create(['title' => 'Broken streetlight']);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('search', 'pothole')
        ->assertSee($match->title)
        ->assertDontSee($other->title);
});

test('complaints index can be filtered by status', function () {
    $user = User::factory()->create();
    $pending = Complaint::factory()->for($user)->create(['status' => ComplaintStatus::Pending]);
    $resolved = Complaint::factory()->resolved()->for($user)->create();

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('status', 'pending')
        ->assertSee($pending->ticket_number)
        ->assertDontSee($resolved->ticket_number);
});

test('complaint can be deleted from index', function () {
    $user = User::factory()->create();
    $complaint = Complaint::factory()->for($user)->create();

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->call('confirmDelete', $complaint->id)
        ->call('delete');

    expect(Complaint::find($complaint->id))->toBeNull();
    expect(Complaint::withTrashed()->find($complaint->id))->not->toBeNull();
});

// Create

test('guests are redirected from complaints create', function () {
    $this->get(route('complaints.create'))->assertRedirect(route('login'));
});

test('authenticated users can view complaints create page', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('complaints.create'))->assertOk();
});

test('complaint can be created', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($user);

    Livewire::test(Create::class)
        ->set('category_id', $category->id)
        ->set('title', 'Broken traffic light')
        ->set('description', 'The traffic light at main junction has been broken for 3 days.')
        ->set('location', 'Main Street Junction')
        ->set('priority', 'high')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('complaints.index'));

    expect(Complaint::where('title', 'Broken traffic light')->exists())->toBeTrue();
});

test('complaint create validates required fields', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(Create::class)
        ->call('save')
        ->assertHasErrors(['category_id', 'title', 'description', 'location']);
});

// Edit

test('guests are redirected from complaints edit', function () {
    $complaint = Complaint::factory()->create();

    $this->get(route('complaints.edit', $complaint))->assertRedirect(route('login'));
});

test('authenticated users can view complaints edit page', function () {
    $user = User::factory()->create();
    $complaint = Complaint::factory()->for($user)->create();

    $this->actingAs($user);

    $this->get(route('complaints.edit', $complaint))->assertOk();
});

test('complaint can be updated', function () {
    $user = User::factory()->create();
    $complaint = Complaint::factory()->for($user)->create();
    $newCategory = Category::factory()->create();

    $this->actingAs($user);

    Livewire::test(Edit::class, ['complaint' => $complaint])
        ->set('category_id', $newCategory->id)
        ->set('title', 'Updated title')
        ->set('description', 'Updated description text here.')
        ->set('location', 'New Location')
        ->set('priority', 'low')
        ->set('status', 'in_progress')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('complaints.index'));

    expect($complaint->fresh()->title)->toBe('Updated title');
    expect($complaint->fresh()->status)->toBe(ComplaintStatus::InProgress);
});

test('resolved_at is set when status changes to resolved', function () {
    $user = User::factory()->create();
    $complaint = Complaint::factory()->for($user)->create(['status' => ComplaintStatus::Pending]);

    $this->actingAs($user);

    Livewire::test(Edit::class, ['complaint' => $complaint])
        ->set('status', 'resolved')
        ->call('save');

    expect($complaint->fresh()->resolved_at)->not->toBeNull();
});
