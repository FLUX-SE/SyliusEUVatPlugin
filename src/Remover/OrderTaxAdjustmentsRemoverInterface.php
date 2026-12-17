<?php

declare(strict_types=1);

namespace FluxSE\SyliusEUVatPlugin\Remover;

use Sylius\Component\Core\Model\OrderInterface;

/**
 * Removes the taxes of an order when the EU reverse charge applies.
 *
 * Decorate it to keep the taxes that are not VAT (a deposit, an eco-participation...).
 */
interface OrderTaxAdjustmentsRemoverInterface
{
    public function remove(OrderInterface $order): void;
}
