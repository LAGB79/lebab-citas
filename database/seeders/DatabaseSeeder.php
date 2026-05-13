<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $admin = User::create([
            'name' => 'Luis Garcia',
            'email' => 'luis@lebab.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $paciente1 = User::create([
            'name' => 'Karen',
            'email' => 'karen@pacientes.com',
            'password' => Hash::make('password123'),
            'role' => 'paciente',
        ]);

        $paciente2 = User::create([
            'name' => 'Nataly',
            'email' => 'nataly@pacientes.com',
            'password' => Hash::make('password123'),
            'role' => 'paciente',
        ]);

        
        $pacientesExtra = User::factory(7)->create(['role' => 'paciente']);

        $servicios = [
            ['name' => 'Consulta Ginecológica', 'description' => 'Revisión general de salud femenina', 'duration_minutes' => 45],
            ['name' => 'Ultrasonido Pélvico', 'description' => 'Estudio de imagenología', 'duration_minutes' => 30],
            ['name' => 'Papanicolaou', 'description' => 'Examen preventivo', 'duration_minutes' => 20],
            ['name' => 'Control Prenatal', 'description' => 'Seguimiento de embarazo', 'duration_minutes' => 40],
            ['name' => 'Colposcopia', 'description' => 'Examen detallado del cuello uterino', 'duration_minutes' => 30],
            ['name' => 'Consulta de Nutrición', 'description' => 'Plan alimenticio personalizado', 'duration_minutes' => 60],
            ['name' => 'Asesoría en Planificación Familiar', 'description' => 'Métodos anticonceptivos', 'duration_minutes' => 30],
            ['name' => 'Terapia Psicológica', 'description' => 'Atención a la salud mental', 'duration_minutes' => 50],
            ['name' => 'Examen de Mama', 'description' => 'Revisión preventiva', 'duration_minutes' => 20],
            ['name' => 'Retiro/Colocación de DIU', 'description' => 'Procedimiento en consultorio', 'duration_minutes' => 30],
        ];

        foreach ($servicios as $servicio) {
            Service::create($servicio);
        }

        for ($i = 1; $i <= 10; $i++) {
            Appointment::create([
                
                'user_id' => rand(2, 3), 
                'service_id' => rand(1, 10),
                'appointment_date' => Carbon::now()->addDays($i)->setHour(10)->setMinute(0),
                'status' => 'confirmada',
            ]);
        }
    }
}