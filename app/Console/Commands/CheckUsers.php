<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check users and their roles';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $users = User::all(['id', 'name', 'nombre', 'email', 'role', 'is_active']);

        $this->info('=== USUARIOS EN LA BASE DE DATOS ===');

        foreach ($users as $user) {
            $nombre = $user->name ?? $user->nombre ?? 'Sin nombre';
            $activo = $user->is_active ? 'Activo' : 'Inactivo';

            $this->line("ID: {$user->id} | Nombre: {$nombre} | Email: {$user->email} | Rol: {$user->role} | Estado: {$activo}");
        }

        return 0;
    }
}
