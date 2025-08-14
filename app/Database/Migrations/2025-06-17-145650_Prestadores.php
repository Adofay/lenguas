<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Prestadores extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pres' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nombre_compl' => [
                'type'       => 'TEXT',
            ],
            'carrera' => [
                'type'       => 'TEXT',
            ],
            'institucion' => [
                'type'       => 'TEXT',
            ],
            'periodo' => [
                'type'       => 'TEXT',
            ],
            'estado' => [
                'type' => 'SQL_SMALLINT',
            ],
        ]);
        $this->forge->addKey('id_pres', true);
        $this->forge->createTable('prestadores');
    }

    public function down()
    {
        $this->forge->dropTable('prestadores');
    }
}
