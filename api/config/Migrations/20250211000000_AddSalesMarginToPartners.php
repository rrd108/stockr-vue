<?php

use Migrations\AbstractMigration;

class AddSalesMarginToPartners extends AbstractMigration
{
    /**
     * Optional fixed margin (%) applied to selling prices of goods bought from this partner,
     * overriding the buyer groups' percentage. NULL means use the group percentage.
     * ALTER TABLE partners ADD COLUMN sales_margin DECIMAL(5,2) NULL DEFAULT NULL;
     *
     * @return void
     */
    public function change()
    {
        $this->table('partners')
            ->addColumn('sales_margin', 'decimal', [
                'default' => null,
                'null' => true,
                'precision' => 5,
                'scale' => 2,
            ])
            ->update();
    }
}
