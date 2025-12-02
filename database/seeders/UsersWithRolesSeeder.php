<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersWithRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Crear usuario administrador
        User::create([
            'name' => 'Administrador TransCopacabana',
            'nombre' => 'Administrador TransCopacabana',
            'email' => 'admin@transcopa.com',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
            'is_active' => true,
            'activo' => true,
            'email_verified_at' => now(),
            'ciudad_id' => 1, // Asumiendo que existe una ciudad con ID 1
        ]);

        // Crear usuario supervisor
        User::create([
            'name' => 'Supervisor de Operaciones',
            'nombre' => 'Supervisor de Operaciones',
            'email' => 'supervisor@transcopa.com',
            'role' => 'supervisor',
            'password' => Hash::make('supervisor123'),
            'is_active' => true,
            'activo' => true,
            'email_verified_at' => now(),
            'ciudad_id' => 1,
        ]);

        // Crear conductor 1
        User::create([
            'name' => 'Juan Carlos Conductor',
            'nombre' => 'Juan Carlos Conductor',
            'email' => 'conductor1@transcopa.com',
            'role' => 'conductor',
            'password' => Hash::make('conductor123'),
            'is_active' => true,
            'activo' => true,
            'email_verified_at' => now(),
            'ciudad_id' => 1,
        ]);

        // Crear conductor 2
        User::create([
            'name' => 'María Elena Conductor',
            'nombre' => 'María Elena Conductor',
            'email' => 'conductor2@transcopa.com',
            'role' => 'conductor',
            'password' => Hash::make('conductor123'),
            'is_active' => true,
            'activo' => true,
            'email_verified_at' => now(),
            'ciudad_id' => 1,
        ]);

        // Crear usuario regular
        User::create([
            'name' => 'Usuario Regular',
            'nombre' => 'Usuario Regular',
            'email' => 'usuario@transcopa.com',
            'role' => 'usuario',
            'password' => Hash::make('usuario123'),
            'is_active' => true,
            'activo' => true,
            'email_verified_at' => now(),
            'ciudad_id' => 1,
        ]);

        // Crear usuarios adicionales para pruebas
        User::create([
            'name' => 'Carlos Mendoza',
            'nombre' => 'Carlos Mendoza',
            'email' => 'carlos.mendoza@transcopa.com',
            'role' => 'conductor',
            'password' => Hash::make('carlos2024'),
            'is_active' => true,
            'activo' => true,
            'email_verified_at' => now(),
            'ciudad_id' => 1,
        ]);

        User::create([
            'name' => 'Ana García',
            'nombre' => 'Ana García',
            'email' => 'ana.garcia@transcopa.com',
            'role' => 'supervisor',
            'password' => Hash::make('ana2024'),
            'is_active' => true,
            'activo' => true,
            'email_verified_at' => now(),
            'ciudad_id' => 1,
        ]);

        User::create([
            'name' => 'Roberto Silva',
            'nombre' => 'Roberto Silva',
            'email' => 'roberto.silva@transcopa.com',
            'role' => 'conductor',
            'password' => Hash::make('roberto2024'),
            'is_active' => false,
            'activo' => false,
            'email_verified_at' => now(),
            'ciudad_id' => 1,
        ]);

        $this->command->info('✅ Usuarios con roles creados exitosamente:');
        $this->command->info('📧 Admin: admin@transcopa.com - Contraseña: admin123');
        $this->command->info('📧 Supervisor: supervisor@transcopa.com - Contraseña: supervisor123');
        $this->command->info('📧 Conductor 1: conductor1@transcopa.com - Contraseña: conductor123');
        $this->command->info('📧 Conductor 2: conductor2@transcopa.com - Contraseña: conductor123');
        $this->command->info('📧 Usuario: usuario@transcopa.com - Contraseña: usuario123');
    }
}
