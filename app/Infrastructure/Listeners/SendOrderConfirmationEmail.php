<?php

namespace App\Infrastructure\Listeners;

use App\Domain\Order\Events\OrderCreated as OrderCreatedEvent;
use App\Mail\OrderConfirmation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationEmail implements ShouldQueue
{
    /**
     * Handles the OrderCreated event by sending a confirmation email to the customer.
     * This is a queued job that will be processed asynchronously.
     *
     * @param OrderCreatedEvent $event The order created event containing the new order
     * @throws \Exception If email sending fails
     */
    public function handle(OrderCreatedEvent $event)
    {
        // \Log::info('OrderCreated event received in SendOrderConfirmationEmail');

        try {
            $order = $event->getOrder();
            $customerEmail = $order->getCustomerEmail();
            
            \Log::info('Sending order confirmation email', [
                'order_id' => $order->getId()->getValue(),
                'customer_email' => $customerEmail
            ]);
            
            Mail::to($customerEmail)
                ->queue(new OrderConfirmation($order));
                
        } catch (\Exception $e) {
            \Log::error('Failed to send order confirmation email: ' . $e->getMessage(), [
                'exception' => $e,
                'order_id' => $order->getId()->getValue() ?? 'unknown'
            ]);
            throw $e;
        }
    }
}