<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsuariosSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'nombre'    => 'pepe',
            'apellido'    => 'Ramos',
            'telefono'    => '5544332299',
            'correo'    => 'superado@gmail.com',
            'direccion'    => 'edomex',
            'clave'    => password_hash('admin12345',PASSWORD_DEFAULT),
            'estado'    => '1',
            'verify'    => '1',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
            'id_rol'    => 1,
        ];

        $this->db->table('usuarios')->insert($data);
    }
}
