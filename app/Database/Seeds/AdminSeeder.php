<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'identidad' => '123456789',
            'nombre'    => 'FES Zaragoza',
            'telefono'    => '5544332299',
            'correo'    => 'superado@gmail.com',
            'direccion'    => 'edomex',
            'mensaje'    => 'Esta va por ti Juanga',
            'interes'    => '10',
            'cuotas'    => '18',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];


        $this->db->table('configuracion')->insert($data);
    }
}
