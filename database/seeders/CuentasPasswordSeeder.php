<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CuentasPasswordSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Clientes: CLI-0001 a CLI-0023 (solo números, mínimo 10)
        for ($i = 1; $i <= 23; $i++) {
            $id = 'CLI-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            $passPlano = '100000' . str_pad($i, 4, '0', STR_PAD_LEFT);

            DB::connection('mysql')->table('Cliente')
                ->where('id_Cliente', $id)
                ->update(['password' => Hash::make($passPlano)]);
        }

        // 2. Recepcionistas: REP-01 a REP-03 (números, mayúsculas y minúsculas, mínimo 10)
        for ($i = 1; $i <= 3; $i++) {
            $id = 'REP-' . str_pad($i, 2, '0', STR_PAD_LEFT);
            $passPlano = 'Recepcion' . str_pad($i, 2, '0', STR_PAD_LEFT);

            DB::connection('mysql')->table('Recepcionista')
                ->where('id_Recepcionista', $id)
                ->update(['password' => Hash::make($passPlano)]);
        }

        // 3. Instructores: INS-0001 a INS-0020 (números y letras mayúsculas solamente, mínimo 10)
        for ($i = 1; $i <= 20; $i++) {
            $id = 'INS-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            $passPlano = 'INSTRUCTOR' . str_pad($i, 4, '0', STR_PAD_LEFT);

            DB::connection('mysql')->table('Instructor')
                ->where('id_Instructor', $id)
                ->update(['password' => Hash::make($passPlano)]);
        }

        // 4. Administradores: ADM-01 a ADM-05 (números, mayúsculas, minúsculas y especiales, mínimo 12)
        for ($i = 1; $i <= 5; $i++) {
            $id = 'ADM-' . str_pad($i, 2, '0', STR_PAD_LEFT);
            $passPlano = 'AdminActiva#' . str_pad($i, 2, '0', STR_PAD_LEFT) . '!';

            DB::connection('mysql')->table('Administrador')
                ->where('id_Admin', $id)
                ->update(['password' => Hash::make($passPlano)]);
        }
    }
}