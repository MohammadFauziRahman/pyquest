<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_landing_page_renders_all_required_sections_assets_and_team(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('LogoPyQuest.png');
        $response->assertSee('icon1.png');
        $response->assertSee('icon4.png');
        $response->assertSee('Konsep Algoritma');
        $response->assertSee('Tiga Modul Inti Algoritma PyQuest');
        $response->assertSee('Algoritma Sorting');
        $response->assertSee('Algoritma Searching');
        $response->assertSee('Graph &amp; Tree', false);
        $response->assertSee('Pendekatan Belajar Terarah di PyQuest');
        $response->assertSee('Mohammad Fauzi Rahman');
        $response->assertSee('M.Rafly Rafiandy');
        $response->assertSee('Ahmad Shogie Pratama');
        $response->assertSee('Muhammad Yudi Fitriayadi');
        $response->assertSee('Daftar Gratis');
    }

    public function test_popup_register_requires_pyquest_id_domain(): void
    {
        $badResponse = $this->postJson(route('register.post'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $badResponse->assertStatus(422)->assertJsonValidationErrors(['email']);

        $goodResponse = $this->postJson(route('register.post'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@pyquest.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $goodResponse->assertOk()->assertJsonFragment([
            'success' => true,
            'redirect' => route('dashboard'),
        ]);
        $this->assertAuthenticated();
    }

    public function test_popup_login_with_pyquest_id_succeeds(): void
    {
        $response = $this->postJson(route('login.post'), [
            'email' => 'fauzi@pyquest.id',
            'password' => 'password',
        ]);

        $response->assertOk()->assertJsonFragment([
            'success' => true,
            'redirect' => route('dashboard'),
        ]);
        $this->assertAuthenticatedAs(User::where('email', 'fauzi@pyquest.id')->first());
    }

    public function test_authenticated_user_can_view_all_four_learning_pages_without_streak_or_concept_collection(): void
    {
        $this->get(route('dashboard'))->assertRedirect();

        $user = User::where('email', 'fauzi@pyquest.id')->first();

        $dash = $this->actingAs($user)->get(route('dashboard'));
        $dash->assertOk()
            ->assertSee('Ruang Belajar Algoritma')
            ->assertSee('Selamat datang, Mohammad')
            ->assertSee('Ringkasan Pencapaian')
            ->assertDontSee('Streak Belajar')
            ->assertDontSee('Concept Collection');

        $belajar = $this->actingAs($user)->get(route('belajar'));
        $belajar->assertOk()
            ->assertSee('Katalog Modul Pembelajaran')
            ->assertSee('Daftar Modul Algoritma PyQuest')
            ->assertDontSee('Concept Collection');

        $detail = $this->actingAs($user)->get(route('belajar.detail', 'bubble-sort'));
        $detail->assertOk()
            ->assertSee('1. Bubble Sort')
            ->assertSee('Coba Kode di Kode Editor Python')
            ->assertSee('Pertanyaan Pemahaman Bubble Sort');

        $game = $this->actingAs($user)->get(route('game'));
        $game->assertOk()
            ->assertSee('Enam Game Edukasi PyQuest')
            ->assertSee('Sorting Challenge');

        $gamePlay = $this->actingAs($user)->get(route('game.play', 'sorting-challenge'));
        $gamePlay->assertOk()
            ->assertSee('Sorting Challenge')
            ->assertSee('Kembali ke Daftar Game');

        $terminal = $this->actingAs($user)->get(route('terminal'));
        $terminal->assertOk()
            ->assertSee('Kode Editor Python Interaktif')
            ->assertSee('Ruang Praktik Kode PyQuest');

        $leaderboard = $this->actingAs($user)->get(route('leaderboard'));
        $leaderboard->assertOk()
            ->assertSee('Leaderboard Experience (XP)')
            ->assertSee('Daftar Peringkat Lengkap')
            ->assertDontSee('Streak Belajar');

        $profil = $this->actingAs($user)->get(route('profil'));
        $profil->assertOk()
            ->assertSee('Profil Pelajar.')
            ->assertSee('Perjalanan Belajarku')
            ->assertDontSee('Concept Collection');
    }

    public function test_sequential_submaterial_unlock_requires_completing_previous_submaterial(): void
    {
        $user = User::where('email', 'fauzi@pyquest.id')->first();

        $this->actingAs($user)
            ->get(route('belajar.detail', 'bubble-sort'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('belajar.detail', 'selection-sort'))
            ->assertRedirect(route('belajar'));

        $this->actingAs($user)
            ->post(route('belajar.complete', 'bubble-sort'))
            ->assertRedirect(route('belajar.detail', 'selection-sort'));

        $this->actingAs($user)
            ->get(route('belajar.detail', 'selection-sort'))
            ->assertOk()
            ->assertSee('2. Selection Sort');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('100')
            ->assertSee('1 dari 10 submateri tuntas dipelajari');
    }

    public function test_free_user_cannot_open_pro_only_material(): void
    {
        $user = User::where('email', 'fauzi@pyquest.id')->first();

        $this->actingAs($user)
            ->get(route('belajar.detail', 'quick-sort'))
            ->assertRedirect(route('paket'));
    }

    public function test_python_terminal_executes_real_python_and_game_awards_xp(): void
    {
        $user = User::where('email', 'fauzi@pyquest.id')->first();

        $pyRes = $this->actingAs($user)->postJson(route('terminal.run'), [
            'code' => "nama = input()\ndef sapa(x):\n    return 'Halo ' + x\nprint(sapa(nama))",
            'stdin' => "PyQuest\n",
        ]);
        $pyRes->assertOk()
            ->assertJson(['success' => true, 'output' => 'Halo PyQuest']);

        $gameRes = $this->actingAs($user)->postJson(route('game.reward', 'sorting-challenge'));
        $gameRes->assertOk()
            ->assertJson(['success' => true, 'added' => 50, 'game_xp' => 50]);

        $this->actingAs($user)
            ->post(route('profil.update'), ['name' => 'Mohammad Fauzi R.', 'email' => 'fauzi@pyquest.id'])
            ->assertRedirect();
        $this->assertSame('Mohammad Fauzi R.', $user->fresh()->name);
    }
}
