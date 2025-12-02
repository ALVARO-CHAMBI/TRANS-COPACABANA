<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ShowCredentials extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'show:credentials';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show user credentials for testing';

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
        $this->info('=== CREDENCIALES DE ACCESO ===');
        $this->line('');

        // Admin
        $this->line('🔑 ADMINISTRADOR:');
        $this->line('Email: admin@transcopa.com');
        $this->line('Password: admin123');
        $this->line('');

        // Supervisores
        $this->line('👥 SUPERVISORES:');
        $this->line('Email: supervisor@transcopa.com | Password: supervisor123');
        $this->line('Email: ana.garcia@transcopa.com | Password: garcia123');
        $this->line('');

        // Conductores
        $this->line('🚌 CONDUCTORES:');
        $this->line('Email: conductor1@transcopa.com | Password: conductor123');
        $this->line('Email: conductor2@transcopa.com | Password: conductor123');
        $this->line('Email: carlos.mendoza@transcopa.com | Password: mendoza123');
        $this->line('');

        // Usuario regular
        $this->line('👤 USUARIO REGULAR:');
        $this->line('Email: usuario@transcopa.com | Password: usuario123');
        $this->line('');

        return 0;
    }
}
