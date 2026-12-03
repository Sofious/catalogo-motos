<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea (o actualiza) el usuario administrador del catálogo.
     *
     * Se puede personalizar con las variables ADMIN_NAME, ADMIN_EMAIL y
     * ADMIN_PASSWORD del archivo .env. Si no existen, usa valores por
     * defecto pensados para desarrollo local.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'usuariounicah@unicah.edu');
        $password = env('ADMIN_PASSWORD', 'unicah');
        $name = env('ADMIN_NAME', 'Usuario UNICAH');

        $usuario = User::firstOrNew(['email' => $email]);

        if (! $usuario->exists) {
            $usuario->name = $name;
        }

        $usuario->password = Hash::make($password);
        $usuario->save();

        $this->command?->info("Usuario administrador listo: {$email}");
    }
}
