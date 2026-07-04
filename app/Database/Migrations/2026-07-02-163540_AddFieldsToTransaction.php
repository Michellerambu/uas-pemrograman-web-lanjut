<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldsToTransaction extends Migration
{
    public function up()
    {
        $this->forge->addColumn('transaction', [
            'biaya_admin' => [
                'type'    => 'DOUBLE',
                'null'    => true,
                'default' => null,
                'after'   => 'diskon',
            ],
            'kupon_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'default'    => null,
                'after'      => 'biaya_admin',
            ],
            'diskon_kupon' => [
                'type'    => 'DOUBLE',
                'null'    => true,
                'default' => null,
                'after'   => 'kupon_code',
            ],
            'cashback' => [
                'type'    => 'DOUBLE',
                'null'    => true,
                'default' => null,
                'after'   => 'diskon_kupon',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', ['biaya_admin', 'kupon_code', 'diskon_kupon', 'cashback']);
    }
}