<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    public function test_register_stores_user_in_database(): void
    {
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.host' => '127.0.0.1',
            'database.connections.mysql.port' => '3306',
            'database.connections.mysql.database' => 'shopdb',
            'database.connections.mysql.username' => 'root',
            'database.connections.mysql.password' => '',
        ]);
        DB::purge('mysql');

        $email = 'codex.feature.20260519@example.com';

        User::where('email', $email)->delete();

        $response = $this->postJson('/api/register', [
            'name' => 'Codex Feature Test',
            'email' => $email,
            'password' => 'secret123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.email', $email);

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'name' => 'Codex Feature Test',
        ], 'mysql');

        User::where('email', $email)->delete();
    }
}
