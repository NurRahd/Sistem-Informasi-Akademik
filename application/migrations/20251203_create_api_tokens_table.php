<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_api_tokens_table extends CI_Migration {
    public function up() {
        $this->dbforge->add_field([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE
            ],
            'token_hash' => [
                'type' => 'TEXT',
                'null' => FALSE
            ],
            'expires_at' => [
                'type' => 'DATETIME',
                'null' => FALSE
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => FALSE
            ]
        ]);
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('api_tokens', TRUE);
    }

    public function down() {
        $this->dbforge->drop_table('api_tokens');
    }
}
