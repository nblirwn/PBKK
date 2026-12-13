<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAddresses extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'label'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'receiver'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'address'      => ['type' => 'TEXT'],
            'city'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'postal_code'  => ['type' => 'VARCHAR', 'constraint' => 10],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('addresses');
    }

    public function down(): void
    {
        $this->forge->dropTable('addresses');
    }
}
