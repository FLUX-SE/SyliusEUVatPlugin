<?php

declare(strict_types=1);

namespace FluxSE\SyliusEUVatPlugin\Remover;

use FluxSE\SyliusEUVatPlugin\Entity\EuropeanChannelAwareInterface;
use FluxSE\SyliusEUVatPlugin\Entity\VATNumberAwareInterface;
use Sylius\Component\Addressing\Model\ZoneInterface;
use Sylius\Component\Core\Model\OrderInterface;

/**
 * Removes the taxes of an order when the EU reverse charge applies.
 *
 * Decorate it to keep the taxes that are not VAT (a deposit, an eco-participation...).
 */
interface OrderTaxAdjustmentsRemoverInterface
{
    /**
     * @param ZoneInterface $zone the tax zone Sylius matched for the order
     * @param array{taxationAddress?: VATNumberAwareInterface, channel?: EuropeanChannelAwareInterface} $context
     */
    public function remove(OrderInterface $order, ZoneInterface $zone, array $context = []): void;
}
