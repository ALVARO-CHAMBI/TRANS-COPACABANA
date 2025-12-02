<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Visuales;
use App\Models\User;

class CheckVisualesData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:visuales';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check visuales data generated';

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
        $this->info('=== RESUMEN DE DATOS DE SOMNOLENCIA ===');
        $this->line('');

        $conductores = User::where('role', 'conductor')->get();
        $totalRegistros = Visuales::count();

        $this->line("Total de registros en la base: $totalRegistros");
        $this->line("Total de conductores: " . $conductores->count());
        $this->line('');

        foreach ($conductores as $conductor) {
            $registrosConductor = Visuales::where('user_id', $conductor->id)->count();
            $registros2023 = Visuales::where('user_id', $conductor->id)->whereYear('fecha', 2023)->count();
            $registros2024 = Visuales::where('user_id', $conductor->id)->whereYear('fecha', 2024)->count();
            $registros2025 = Visuales::where('user_id', $conductor->id)->whereYear('fecha', 2025)->count();

            $this->line("👤 {$conductor->name}:");
            $this->line("   Total: $registrosConductor registros");
            $this->line("   2023: $registros2023 | 2024: $registros2024 | 2025: $registros2025");
            $this->line('');
        }

        // Estadísticas por estado
        $this->line('=== ESTADÍSTICAS POR ESTADO ===');
        $estados = Visuales::select('estado')
                          ->selectRaw('count(*) as total')
                          ->groupBy('estado')
                          ->get();

        foreach ($estados as $estado) {
            $this->line("🔸 {$estado->estado}: {$estado->total} eventos");
        }

        $this->line('');
        $this->line('=== ESTADÍSTICAS POR AÑO ===');
        $añosData = Visuales::selectRaw('YEAR(fecha) as año, count(*) as total')
                           ->groupBy('año')
                           ->orderBy('año')
                           ->get();

        foreach ($añosData as $año) {
            $this->line("📅 {$año->año}: {$año->total} eventos");
        }

        return 0;
    }
}
