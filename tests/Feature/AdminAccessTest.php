<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_routes_and_turkish_login(): void
    {
        $this->withoutVite()->get('/')->assertOk();
        $this->get('/up')->assertOk();
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Giriş');
        $this->get('/admin/register')->assertNotFound();
        $this->assertSame('tr', app()->getLocale());
        $this->assertSame('Europe/Istanbul', date_default_timezone_get());
    }

    public function test_regular_users_cannot_access_the_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->withoutVite()->get('/admin/login')->assertOk();

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'password'])
            ->call('authenticate')
            ->assertHasErrors(['data.email']);
        $this->assertGuest();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_sign_in_and_sign_out(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->withoutVite()->get('/admin/login')->assertOk();

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'yanlis-parola'])
            ->call('authenticate')
            ->assertHasErrors(['data.email']);
        $this->assertGuest();

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'password'])
            ->call('authenticate')
            ->assertHasNoErrors();
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk();

        $this->post('/admin/logout')->assertRedirect();
        $this->assertGuest();
    }

    public function test_repeated_failed_attempts_limit_admin_login(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->withoutVite()->get('/admin/login')->assertOk();

        $login = Livewire::test(Login::class);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $login->fillForm(['email' => $admin->email, 'password' => 'yanlis-parola'])
                ->call('authenticate')
                ->assertHasErrors(['data.email']);
        }

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'password'])
            ->call('authenticate');

        $this->assertGuest();
    }

    public function test_admin_creation_hashes_password_and_rejects_duplicate_email(): void
    {
        $password = 'Sentetik test parolası 42';

        $this->artisan('cilingirweb:admin-olustur')
            ->expectsQuestion('Yönetici adı', 'Test Yöneticisi')
            ->expectsQuestion('E-posta adresi', 'admin@example.test')
            ->expectsQuestion('Parola (en az 15 karakter)', $password)
            ->expectsQuestion('Parolayı doğrulayın', $password)
            ->assertSuccessful();

        $admin = User::query()->where('email', 'admin@example.test')->sole();
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check($password, $admin->password));

        $this->artisan('cilingirweb:admin-olustur')
            ->expectsQuestion('Yönetici adı', 'İkinci Test')
            ->expectsQuestion('E-posta adresi', 'ADMIN@example.test')
            ->expectsQuestion('Parola (en az 15 karakter)', $password)
            ->expectsQuestion('Parolayı doğrulayın', $password)
            ->assertFailed();
        $this->assertDatabaseCount('users', 1);
    }
}
