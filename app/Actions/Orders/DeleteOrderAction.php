<?php

namespace App\Actions\Orders;

class DeleteOrderAction
{
    public function __construct(private readonly FindOrderByIdAction $findOrderByIdAction)
    {
    }

    public function execute(int $id, ?string $demoContext = null): void
    {
        $this->findOrderByIdAction->execute($id, $demoContext)->delete();
    }
}
