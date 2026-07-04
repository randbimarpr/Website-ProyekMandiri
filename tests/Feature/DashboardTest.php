<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('siswa can access dashboard', function () {
    $user = User::factory()->create(['role' => 'siswa']);
    
    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertViewIs('dashboard.siswa');
});

test('guru can access dashboard', function () {
    $user = User::factory()->create(['role' => 'guru']);
    
    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertViewIs('dashboard.guru');
});

test('admin can access dashboard', function () {
    $user = User::factory()->create(['role' => 'admin']);
    
    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertViewIs('dashboard.admin');
});

test('kepala sekolah can access dashboard', function () {
    $user = User::factory()->create(['role' => 'kepala_sekolah']);
    
    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertViewIs('dashboard.kepsek');
});
