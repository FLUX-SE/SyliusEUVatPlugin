<?php

declare(strict_types=1);

namespace FluxSE\SyliusEUVatPlugin\Applicator;

use FluxSE\SyliusEUVatPlugin\Checker\VatRateEligibilityCheckerInterface;
use FluxSE\SyliusEUVatPlugin\Extractor\ChannelExtractorInterface;
use FluxSE\SyliusEUVatPlugin\Extractor\TaxationAddressExtractorInterface;
use FluxSE\SyliusEUVatPlugin\Remover\OrderTaxAdjustmentsRemover;
use FluxSE\SyliusEUVatPlugin\Remover\OrderTaxAdjustmentsRemoverInterface;
use Sylius\Component\Addressing\Model\ZoneInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Taxation\Applicator\OrderTaxesApplicatorInterface;

final class OrderEuropeanVATNumberApplicator implements OrderTaxesApplicatorInterface
{
    public function __construct(
        private TaxationAddressExtractorInterface $taxationAddressExtractor,
        private ChannelExtractorInterface $channelExtractor,
        private VatRateEligibilityCheckerInterface $intraCommunityVATRateEligibilityChecker,
        private OrderTaxAdjustmentsRemoverInterface $orderTaxAdjustmentsRemover = new OrderTaxAdjustmentsRemover(),
    ) {
    }

    public function apply(OrderInterface $order, ZoneInterface $zone): void
    {
        $taxationAddress = $this->taxationAddressExtractor->extract($order);
        if (null === $taxationAddress) {
            return;
        }

        $channel = $this->channelExtractor->extract($order);
        if (null === $channel) {
            return;
        }

        if (false === $this->intraCommunityVATRateEligibilityChecker->check(
            $taxationAddress,
            $channel,
        )) {
            return;
        }

        $this->orderTaxAdjustmentsRemover->remove($order, $zone, [
            'taxationAddress' => $taxationAddress,
            'channel' => $channel,
        ]);
    }
}
