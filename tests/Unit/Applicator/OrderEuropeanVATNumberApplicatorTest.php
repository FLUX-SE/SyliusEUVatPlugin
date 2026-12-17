<?php

declare(strict_types=1);

namespace Tests\FluxSE\SyliusEUVatPlugin\Unit\Applicator;

use FluxSE\SyliusEUVatPlugin\Applicator\OrderEuropeanVATNumberApplicator;
use FluxSE\SyliusEUVatPlugin\Checker\VatRateEligibilityCheckerInterface;
use FluxSE\SyliusEUVatPlugin\Extractor\ChannelExtractorInterface;
use FluxSE\SyliusEUVatPlugin\Extractor\TaxationAddressExtractorInterface;
use FluxSE\SyliusEUVatPlugin\Remover\OrderTaxAdjustmentsRemoverInterface;
use PHPUnit\Framework\TestCase;
use Sylius\Component\Addressing\Model\ZoneInterface;
use Sylius\Component\Core\Model\AdjustmentInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Tests\FluxSE\SyliusEUVatPlugin\App\Entity\Addressing\Address;
use Tests\FluxSE\SyliusEUVatPlugin\App\Entity\Channel\Channel;

final class OrderEuropeanVATNumberApplicatorTest extends TestCase
{
    public function testItGivesTheOrderToTheRemoverWhenTheReverseChargeApplies(): void
    {
        $order = $this->createMock(OrderInterface::class);
        $order->expects(self::never())->method('removeAdjustmentsRecursively');

        $remover = $this->createMock(OrderTaxAdjustmentsRemoverInterface::class);
        $remover->expects(self::once())->method('remove')->with($order);

        $this->createApplicator(eligible: true, remover: $remover)->apply($order, $this->createMock(ZoneInterface::class));
    }

    public function testItLeavesTheTaxesWhenTheReverseChargeDoesNotApply(): void
    {
        $remover = $this->createMock(OrderTaxAdjustmentsRemoverInterface::class);
        $remover->expects(self::never())->method('remove');

        $this->createApplicator(eligible: false, remover: $remover)->apply(
            $this->createMock(OrderInterface::class),
            $this->createMock(ZoneInterface::class),
        );
    }

    public function testItRemovesEveryTaxAdjustmentByDefault(): void
    {
        $order = $this->createMock(OrderInterface::class);
        $order->expects(self::once())->method('removeAdjustmentsRecursively')->with(AdjustmentInterface::TAX_ADJUSTMENT);

        $this->createApplicator(eligible: true)->apply($order, $this->createMock(ZoneInterface::class));
    }

    private function createApplicator(bool $eligible, ?OrderTaxAdjustmentsRemoverInterface $remover = null): OrderEuropeanVATNumberApplicator
    {
        $taxationAddressExtractor = $this->createMock(TaxationAddressExtractorInterface::class);
        $taxationAddressExtractor->method('extract')->willReturn(new Address());

        $channelExtractor = $this->createMock(ChannelExtractorInterface::class);
        $channelExtractor->method('extract')->willReturn(new Channel());

        $eligibilityChecker = $this->createMock(VatRateEligibilityCheckerInterface::class);
        $eligibilityChecker->method('check')->willReturn($eligible);

        if (null === $remover) {
            return new OrderEuropeanVATNumberApplicator($taxationAddressExtractor, $channelExtractor, $eligibilityChecker);
        }

        return new OrderEuropeanVATNumberApplicator($taxationAddressExtractor, $channelExtractor, $eligibilityChecker, $remover);
    }
}
