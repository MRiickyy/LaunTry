<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    /**
     * Ensure the statuses follow the expected forward laundry workflow.
     */
    public function test_statuses_follow_the_forward_workflow(): void
    {
        $this->assertSame(OrderStatus::Washing, OrderStatus::Received->next());
        $this->assertSame(OrderStatus::Drying, OrderStatus::Washing->next());
        $this->assertSame(OrderStatus::Ironing, OrderStatus::Drying->next());
        $this->assertSame(OrderStatus::Ready, OrderStatus::Ironing->next());
        $this->assertSame(OrderStatus::Completed, OrderStatus::Ready->next());
        $this->assertNull(OrderStatus::Completed->next());
        $this->assertNull(OrderStatus::Cancelled->next());
    }

    /**
     * Ensure every one-tap action label describes the next workflow step.
     */
    public function test_one_tap_labels_describe_the_next_step(): void
    {
        $this->assertSame('Mulai Cuci', OrderStatus::Received->nextActionLabel());
        $this->assertSame('Keringkan', OrderStatus::Washing->nextActionLabel());
        $this->assertSame('Setrika', OrderStatus::Drying->nextActionLabel());
        $this->assertSame('Siap Diambil', OrderStatus::Ironing->nextActionLabel());
        $this->assertSame('Selesaikan', OrderStatus::Ready->nextActionLabel());
        $this->assertNull(OrderStatus::Completed->nextActionLabel());
        $this->assertNull(OrderStatus::Cancelled->nextActionLabel());
    }

    /**
     * Ensure statuses only move forward or cancel, and never stay the same.
     */
    public function test_statuses_only_move_forward_or_cancel(): void
    {
        $this->assertTrue(OrderStatus::Received->canTransitionTo(OrderStatus::Washing));
        $this->assertTrue(OrderStatus::Received->canTransitionTo(OrderStatus::Ready));
        $this->assertTrue(OrderStatus::Received->canTransitionTo(OrderStatus::Cancelled));

        $this->assertFalse(OrderStatus::Washing->canTransitionTo(OrderStatus::Received));
        $this->assertFalse(OrderStatus::Ready->canTransitionTo(OrderStatus::Washing));
        $this->assertFalse(OrderStatus::Received->canTransitionTo(OrderStatus::Received));
    }

    /**
     * Ensure completed and cancelled statuses are terminal.
     */
    public function test_completed_and_cancelled_statuses_are_terminal(): void
    {
        $this->assertTrue(OrderStatus::Completed->isTerminal());
        $this->assertTrue(OrderStatus::Cancelled->isTerminal());
        $this->assertFalse(OrderStatus::Ready->isTerminal());

        foreach (OrderStatus::cases() as $status) {
            $this->assertFalse(OrderStatus::Completed->canTransitionTo($status));
            $this->assertFalse(OrderStatus::Cancelled->canTransitionTo($status));
        }

        $this->assertSame([], OrderStatus::Completed->allowedTransitions());
        $this->assertSame([], OrderStatus::Cancelled->allowedTransitions());
    }

    /**
     * Ensure allowed transitions include later stages and cancellation.
     */
    public function test_allowed_transitions_include_later_stages_and_cancellation(): void
    {
        $this->assertSame([
            OrderStatus::Drying,
            OrderStatus::Ironing,
            OrderStatus::Ready,
            OrderStatus::Completed,
            OrderStatus::Cancelled,
        ], OrderStatus::Washing->allowedTransitions());
    }
}
