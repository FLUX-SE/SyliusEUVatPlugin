<?php

declare(strict_types=1);

use Behat\Config\Config;
use Symfony\Component\Yaml\Yaml;

$addressBookSuite = 'vendor/sylius/sylius/src/Sylius/Behat/Resources/config/suites/api/account/address_book';

// Behat 4 only accepts PHP configuration imports.
$config = Yaml::parseFile(__DIR__ . '/behat.config.yaml');
$config['default']['suites'] = Yaml::parseFile(__DIR__ . '/tests/Behat/Resources/suites.yaml')['default']['suites'];

return (new Config($config))->import(
    is_file(__DIR__ . '/' . $addressBookSuite . '.php') ? $addressBookSuite . '.php' : $addressBookSuite . '.yml',
);
