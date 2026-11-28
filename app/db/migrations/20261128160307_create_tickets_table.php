<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateTicketsTable extends AbstractMigration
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
        $table = $this->table("tickets");

        $table
            ->addColumn("user_id", "integer", ["signed" => false, "null" => false])
            ->addColumn("event_id", "integer", ["signed" => false, "null" => false])
            ->addColumn("booked_at", "datetime", ["default" => "CURRENT_TIMESTAMP", "null" => false])
            ->addForeignKey("user_id", "users", "id", ["delete" => "CASCADE"])
            ->addForeignKey("event_id", "events", "id", ["delete" => "CASCADE"])
            ->addIndex(["user_id", "event_id"], ["unique" => true])
            ->create();
    }
}
