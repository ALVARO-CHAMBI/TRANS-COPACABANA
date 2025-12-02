<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Visuales;
use App\Models\User;
use Carbon\Carbon;

class VisualesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Obtener todos los conductores
        $conductores = User::whereIn('role', ['conductor'])->get();

        if ($conductores->isEmpty()) {
            $this->command->info('No hay conductores en la base de datos. Creando algunos...');
            // Si no hay conductores, crear algunos
            $this->createConductores();
            $conductores = User::whereIn('role', ['conductor'])->get();
        }

        $this->command->info('Generando datos de somnolencia para ' . $conductores->count() . ' conductores...');

        // Generar datos para cada año (2023, 2024, 2025)
        $años = [2023, 2024, 2025];

        foreach ($años as $año) {
            $this->command->info("Generando datos para el año $año...");

            foreach ($conductores as $conductor) {
                $this->generarDatosConductor($conductor, $año);
            }
        }

        $this->command->info('¡Datos de somnolencia generados exitosamente!');
    }

    private function createConductores()
    {
        $conductores = [
            [
                'name' => 'Juan Carlos Mendoza',
                'nombre' => 'Juan Carlos Mendoza',
                'email' => 'juan.mendoza@transcopa.com',
                'password' => bcrypt('conductor123'),
                'role' => 'conductor',
                'is_active' => true,
                'ci' => '12345678',
                'numero_placa' => 'TCP-001'
            ],
            [
                'name' => 'María Elena Quispe',
                'nombre' => 'María Elena Quispe',
                'email' => 'maria.quispe@transcopa.com',
                'password' => bcrypt('conductor123'),
                'role' => 'conductor',
                'is_active' => true,
                'ci' => '87654321',
                'numero_placa' => 'TCP-002'
            ],
            [
                'name' => 'Pedro Ramirez Silva',
                'nombre' => 'Pedro Ramirez Silva',
                'email' => 'pedro.ramirez@transcopa.com',
                'password' => bcrypt('conductor123'),
                'role' => 'conductor',
                'is_active' => true,
                'ci' => '11223344',
                'numero_placa' => 'TCP-003'
            ]
        ];

        foreach ($conductores as $conductor) {
            User::create($conductor);
        }
    }

    private function generarDatosConductor($conductor, $año)
    {
        // Patrones realistas de somnolencia por mes
        $patronesPorMes = [
            1 => rand(5, 15),   // Enero - vacaciones, menos tráfico
            2 => rand(8, 18),   // Febrero - regreso de vacaciones
            3 => rand(12, 22),  // Marzo - incremento actividad
            4 => rand(10, 20),  // Abril - tiempo normal
            5 => rand(15, 25),  // Mayo - incremento fatiga
            6 => rand(18, 28),  // Junio - winter (Bolivia), más fatiga
            7 => rand(20, 30),  // Julio - peak winter, más somnolencia
            8 => rand(15, 25),  // Agosto - disminuye un poco
            9 => rand(12, 22),  // Septiembre - mejora el clima
            10 => rand(8, 18),  // Octubre - mejor tiempo
            11 => rand(10, 20), // Noviembre - temporada normal
            12 => rand(6, 16),  // Diciembre - fin de año, menos actividad
        ];

        // Estados de somnolencia más comunes
        $estados = [
            'OJOS CERRADOS' => 70,      // 70% de probabilidad
            'PARPADEO LENTO' => 15,     // 15% de probabilidad
            'CABEZA LADEADA' => 10,     // 10% de probabilidad
            'SOMNOLENCIA DETECTADA' => 5 // 5% de probabilidad
        ];

        foreach ($patronesPorMes as $mes => $cantidadEventos) {
            for ($i = 0; $i < $cantidadEventos; $i++) {
                // Generar fecha aleatoria del mes
                $fechaInicio = Carbon::createFromDate($año, $mes, 1);
                $fechaFin = $fechaInicio->copy()->endOfMonth();
                $fechaAleatoria = Carbon::createFromTimestamp(
                    rand($fechaInicio->timestamp, $fechaFin->timestamp)
                );

                // Seleccionar estado basado en probabilidades
                $estadoSeleccionado = $this->seleccionarEstadoPorProbabilidad($estados);

                // Generar hora realista (más eventos en horarios de mayor fatiga)
                $horasConMayorFatiga = [
                    '02:00:00', '03:00:00', '14:00:00', '15:00:00', // Horas de mayor somnolencia natural
                    '22:00:00', '23:00:00', '01:00:00', '16:00:00'  // Turnos nocturnos y post-almuerzo
                ];

                $horasNormales = [
                    '06:00:00', '07:00:00', '08:00:00', '09:00:00', '10:00:00',
                    '11:00:00', '12:00:00', '17:00:00', '18:00:00', '19:00:00',
                    '20:00:00', '21:00:00'
                ];

                // 60% de probabilidad de que sea en hora de mayor fatiga
                $hora = rand(1, 100) <= 60
                    ? $horasConMayorFatiga[array_rand($horasConMayorFatiga)]
                    : $horasNormales[array_rand($horasNormales)];

                Visuales::create([
                    'user_id' => $conductor->id,
                    'fecha' => $fechaAleatoria->format('Y-m-d'),
                    'hora' => $hora,
                    'estado' => $estadoSeleccionado,
                    'created_at' => $fechaAleatoria,
                    'updated_at' => $fechaAleatoria
                ]);
            }
        }

        $this->command->info("✓ Datos generados para {$conductor->name} - Año $año");
    }

    private function seleccionarEstadoPorProbabilidad($estados)
    {
        $random = rand(1, 100);
        $acumulado = 0;

        foreach ($estados as $estado => $probabilidad) {
            $acumulado += $probabilidad;
            if ($random <= $acumulado) {
                return $estado;
            }
        }

        return 'OJOS CERRADOS'; // Por defecto
    }
}
