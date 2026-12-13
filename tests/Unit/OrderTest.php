<?php

namespace Tests\Unit;

use App\Models\Order;
use PHPUnit\Framework\TestCase;

class OrderTest extends TestCase
{
    /**
     * Ensure the remaining amount subtracts payments without going negative.
     */
    public function test_remaining_amount_accounts_for_paid_amount(): void
    {
        $order = new Order([
            'total_price' => 100000,
            'paid_amount' => 40000,
        ]);

        $this->assertSame(60000, $order->remainingAmount());

        $order->paid_amount = 120000;

        $this->assertSame(0, $order->remainingAmount());
    }
}
