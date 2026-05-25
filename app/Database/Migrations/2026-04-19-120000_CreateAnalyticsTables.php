<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAnalyticsTables extends Migration
{
    public function up(): void
    {
        // --- analytics_visitors ---
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'visitor_id'   => ['type' => 'VARCHAR', 'constraint' => 32],
            'ip_address'   => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'country'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'region'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'city'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'device_type'  => ['type' => 'ENUM', 'constraint' => ['desktop', 'mobile', 'tablet'], 'default' => 'desktop'],
            'browser'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'os'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'user_agent'   => ['type' => 'TEXT', 'null' => true],
            'language'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'first_visit'  => ['type' => 'DATETIME'],
            'last_visit'   => ['type' => 'DATETIME'],
            'total_visits' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('visitor_id');
        $this->forge->addKey('last_visit');
        $this->forge->createTable('analytics_visitors', true);

        // --- analytics_sessions ---
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'session_id'     => ['type' => 'VARCHAR', 'constraint' => 32],
            'visitor_id'     => ['type' => 'VARCHAR', 'constraint' => 32],
            'user_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'start_time'     => ['type' => 'DATETIME'],
            'end_time'       => ['type' => 'DATETIME', 'null' => true],
            'duration'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'is_bounce'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'entry_page'     => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'exit_page'      => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'page_count'     => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 1],
            'traffic_source' => ['type' => 'ENUM', 'constraint' => ['direct', 'organic', 'referral', 'social', 'email', 'paid'], 'default' => 'direct'],
            'referrer_url'   => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'utm_source'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'utm_medium'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'utm_campaign'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'utm_term'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'utm_content'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'     => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('session_id');
        $this->forge->addKey('visitor_id');
        $this->forge->addKey('created_at');
        $this->forge->createTable('analytics_sessions', true);

        // --- analytics_page_views ---
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'session_id'   => ['type' => 'VARCHAR', 'constraint' => 32],
            'visitor_id'   => ['type' => 'VARCHAR', 'constraint' => 32],
            'user_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'page_url'     => ['type' => 'VARCHAR', 'constraint' => 500],
            'page_title'   => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'time_on_page' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'is_entry'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_exit'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'   => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('session_id');
        $this->forge->addKey('visitor_id');
        $this->forge->addKey('created_at');
        $this->forge->createTable('analytics_page_views', true);

        // --- analytics_clicks (heatmap data) ---
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'session_id'   => ['type' => 'VARCHAR', 'constraint' => 32],
            'page_url'     => ['type' => 'VARCHAR', 'constraint' => 500],
            'x_percent'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'y_percent'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'element_tag'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'element_text' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'created_at'   => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('session_id');
        $this->forge->addKey('page_url');
        $this->forge->createTable('analytics_clicks', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('analytics_clicks', true);
        $this->forge->dropTable('analytics_page_views', true);
        $this->forge->dropTable('analytics_sessions', true);
        $this->forge->dropTable('analytics_visitors', true);
    }
}
