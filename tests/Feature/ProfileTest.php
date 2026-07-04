<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('profile can be updated with avatar', function () {
    $user = User::factory()->create([
        'role' => 'siswa',
        'gender' => 'L',
    ]);

    $avatar = UploadedFile::fake()->image('new_avatar.jpg');

    $response = $this->actingAs($user)
        ->post(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '08123456789',
            'address' => 'Updated Address',
            'gender' => 'P',
            'avatar' => $avatar,
        ]);

    $response->assertRedirect(route('profile.index'));
    $response->assertSessionHas('success', 'Profil Anda berhasil diperbarui.');

    $user->refresh();
    $this->assertEquals('Updated Name', $user->name);
    $this->assertEquals('updated@example.com', $user->email);
    $this->assertEquals('08123456789', $user->phone);
    $this->assertEquals('Updated Address', $user->address);
    $this->assertEquals('P', $user->gender);
    $this->assertNotNull($user->avatar);
    
    $fullPath = public_path($user->avatar);
    $this->assertFileExists($fullPath);

    // Clean up
    @unlink($fullPath);
});

test('profile update validates avatar file', function () {
    $user = User::factory()->create([
        'role' => 'siswa',
        'gender' => 'L',
    ]);

    // Send a non-image file
    $document = UploadedFile::fake()->create('document.pdf', 100);

    $response = $this->actingAs($user)
        ->post(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '08123456789',
            'address' => 'Updated Address',
            'gender' => 'P',
            'avatar' => $document,
        ]);

    $response->assertSessionHasErrors(['avatar']);
});
