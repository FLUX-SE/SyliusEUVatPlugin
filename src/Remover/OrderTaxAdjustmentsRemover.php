<?php

declare(strict_types=1);

namespace FluxSE\SyliusEUVatPlugin\Remover;

use Sylius\Component\Addressing\Model\ZoneInterface;
use Sylius\Component\Core\Model\AdjustmentInterface;
use Sylius\Component\Core\Model\OrderInterface;

final class OrderTaxAdjustmentsRemover implements OrderTaxAdjustmentsRemoverInterface
{
    public function remove(OrderInterface $order, ZoneInterface $zone, array $context = []): void
    {
        $order->removeAdjustmentsRecursively(AdjustmentInterface::TAX_ADJUSTMENT);
    }
}
