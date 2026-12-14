<?php

declare(strict_types=1);

namespace Tests\FluxSE\SyliusEUVatPlugin\Behat\Page\Shop\Checkout;

use Sylius\Behat\Page\Shop\Checkout\SelectShippingPage as BaseSelectShippingPage;
use Sylius\Behat\Service\DriverHelper;

final class SelectShippingPage extends BaseSelectShippingPage
{
    public function nextStep(): void
    {
        $session = $this->getSession();

        if (DriverHelper::isJavascript($session->getDriver())) {
            // Let the debounced shipping method update start before checking the loading indicator.
            usleep(500000);
            DriverHelper::waitForFormToStopLoading($session, 5000);
        }

        parent::nextStep();
    }
}
