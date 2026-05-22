<?php

use App\Models\Department;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $department = Department::factory()->create();
    $this->user = User::factory()->create(['department_id' => $department->id]);
    $this->user->assignRole('colaborador');
});

it('registers point actions for collaborator', function () {
    $this->actingAs($this->user)
        ->post(route('ponto.store'), ['action' => 'iniciar'])
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->post(route('ponto.store'), ['action' => 'pausa'])
        ->assertSessionHas('success');

    $this->post(route('ponto.store'), ['action' => 'pausa'])
        ->assertSessionHas('success');

    $this->post(route('ponto.store'), ['action' => 'finalizar'])
        ->assertSessionHas('success');

    expect($this->user->pointRecords()->count())->toBe(4);
});

it('blocks start without permission', function () {
    $user = User::factory()->create();
    $user->syncRoles([]);

    $this->actingAs($user)
        ->post(route('ponto.store'), ['action' => 'iniciar'])
        ->assertForbidden();
});
