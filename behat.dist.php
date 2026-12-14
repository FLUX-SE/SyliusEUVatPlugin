<?php

declare(strict_types=1);

use Behat\Config\Config;

$addressBookSuite = 'vendor/sylius/sylius/src/Sylius/Behat/Resources/config/suites/api/account/address_book';

return (new Config())->import([
    is_file(__DIR__ . '/' . $addressBookSuite . '.php') ? $addressBookSuite . '.php' : $addressBookSuite . '.yml',
    'behat.config.yaml',
]);
