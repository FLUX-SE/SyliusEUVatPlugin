<?php

declare(strict_types=1);

namespace Tests\FluxSE\SyliusEUVatPlugin\Behat\Page\Shop\Checkout;

use Behat\Mink\Exception\ElementNotFoundException;
use Sylius\Behat\Page\Shop\Checkout\AddressPage as BaseAddressPage;
use Sylius\Behat\Service\DriverHelper;

class AddressPage extends BaseAddressPage implements AddressPageInterface
{
    /**
     * @return array<string, string>
     */
    protected function getDefinedElements(): array
    {
        /** @var array<string, string> $definedElements */
        $definedElements = array_merge(parent::getDefinedElements(), [
            'billing_vat_number' => '[data-test-billing-address] [data-test-vat-number]',
            'shipping_vat_number' => '[data-test-shipping-address] [data-test-vat-number]',
        ]);

        return $definedElements;
    }

    public function specifyShippingVatNumber(string $vatNumber): void
    {
        $this->waitForElement('[data-test-shipping-address] [data-test-vat-number]');
        $this->fillVatNumber('shipping_vat_number', $vatNumber);
    }

    public function tryToSpecifyShippingVatNumber(string $vatNumber): void
    {
        $this->waitForElement('[data-test-shipping-address] [data-test-vat-number]', 1000);

        try {
            $this->fillVatNumber('shipping_vat_number', $vatNumber);
        } catch (ElementNotFoundException) {
            // Do nothing
        }
    }

    public function specifyBillingVatNumber(string $vatNumber): void
    {
        $this->waitForElement('[data-test-billing-address] [data-test-vat-number]');
        $this->fillVatNumber('billing_vat_number', $vatNumber);
    }

    public function tryToSpecifyBillingVatNumber(string $vatNumber): void
    {
        $this->waitForElement('[data-test-billing-address] [data-test-vat-number]', 1000);

        try {
            $this->fillVatNumber('billing_vat_number', $vatNumber);
        } catch (ElementNotFoundException) {
            // Do nothing
        }
    }

    public function hasShippingVatNumberInput(): bool
    {
        $this->waitForElementUpdate('form');

        return $this->hasElement('shipping_vat_number');
    }

    public function hasBillingVatNumberInput(): bool
    {
        $this->waitForElementUpdate('form');

        return $this->hasElement('billing_vat_number');
    }

    public function nextStep(): void
    {
        $this->waitForElementUpdate('form');
        $this->getElement('next_step')->press();
        DriverHelper::waitForPageToLoad($this->getSession());
    }

    private function fillVatNumber(string $element, string $vatNumber): void
    {
        $field = $this->getElement($element);
        $field->setValue($vatNumber);

        if (DriverHelper::isJavascript($this->getSession()->getDriver())) {
            // Commit the change before the next action can trigger a competing Live Component update.
            $field->blur();
            $this->waitForElementUpdate('form');
            DriverHelper::waitForFormToStopLoading($this->getSession(), 5000);
        }
    }

    private function waitForElement(string $selector, int $timeout = 5000): void
    {
        $this->waitForElementUpdate('form');

        // @phpstan-ignore-next-line
        if (method_exists(DriverHelper::class, 'waitForElement')) {
            DriverHelper::waitForElement($this->getSession(), $selector, $timeout);

            return;
        }

        $encodedSelector = json_encode($selector);
        if (false === $encodedSelector) {
            $encodedSelector = '"' . addslashes($selector) . '"';
        }

        $this->getSession()->wait($timeout, sprintf('document.querySelector(%s) !== null', $encodedSelector));
    }
}
