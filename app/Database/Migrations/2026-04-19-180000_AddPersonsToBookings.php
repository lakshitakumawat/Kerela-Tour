<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPersonsToBookings extends Migration
{
    public function up()
    {
        $this->forge->addColumn('bookings', [
            'persons' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
                'after'      => 'booking_date',
            ],
            'total_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
                'after'      => 'persons',
            ],
            'special_req' => [
                'type'    => 'TEXT',
                'null'    => true,
                'after'   => 'total_amount',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('bookings', ['persons', 'total_amount', 'special_req']);
    }
}
