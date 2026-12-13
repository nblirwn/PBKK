<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrders extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'code'             => ['type' => 'VARCHAR', 'constraint' => 30],
            'status'           => ['type' => 'ENUM', 'constraint' => ['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'], 'default' => 'pending_payment'],
            'subtotal'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'shipping_cost'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 15000],
            'total'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'shipping_address' => ['type' => 'TEXT'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('orders');
    }

    public function down(): void
    {
        $this->forge->dropTable('orders');
    }
}
