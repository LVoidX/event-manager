<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateUsersTable extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
        $table = $this->table("users");
        $table->addColumn("username", "string", ["limit" => 50, "null" => false]);
        $table->addColumn("email","string", ["limit"=> 255, "null" => false]);
        $table->addColumn("password_hash","string", ["limit"=> 255, "null" => false]);
        $table->addColumn("role", "enum", ["values" => ["visitor", "staff", "manager"], "default" => "visitor"]);
        $table->addColumn("created_at","datetime", ["default" => "CURRENT_TIMESTAMP"]);
        $table->addIndex(["username"], ["unique" => true]);
        $table->addIndex(["email"], ["unique" => true]);
        $table->create();
    }
}
