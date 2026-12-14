<?php

declare(strict_types=1);

namespace Tests\FluxSE\SyliusEUVatPlugin\Behat\Context\Api;

use ApiPlatform\Metadata\Resource\Factory\ResourceMetadataCollectionFactoryInterface;
use Behat\Behat\Context\Context;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Tests\FluxSE\SyliusEUVatPlugin\App\Entity\Addressing\Address;
use Webmozart\Assert\Assert;

final class AddressApiMappingContext implements Context
{
    private Address $address;

    public function __construct(
        private readonly RouterInterface $router,
        private readonly string $apiPrefix,
        private readonly ResourceMetadataCollectionFactoryInterface $metadataFactory,
        private readonly DenormalizerInterface $serializer,
    ) {
    }

    /** @Then the Sylius shop and admin address routes should be registered */
    public function theSyliusShopAndAdminAddressRoutesShouldBeRegistered(): void
    {
        $routes = $this->router->getRouteCollection();

        Assert::notNull($routes->get('sylius_api_shop_address_get_collection'));
        Assert::notNull($routes->get('sylius_api_admin_address_get'));
    }

    /** @Then all address API routes should use the Sylius shop or admin API prefix */
    public function allAddressApiRoutesShouldUseTheSyliusPrefixes(): void
    {
        $pattern = '~^' . preg_quote($this->apiPrefix, '~') . '/(?:shop|admin)/~';
        foreach ($this->router->getRouteCollection() as $name => $route) {
            if (Address::class !== $route->getDefault('_api_resource_class')) {
                continue;
            }

            Assert::regex(
                $route->getPath(),
                $pattern,
                sprintf('Address route "%s" must use a Sylius API prefix.', $name),
            );
        }
    }

    /** @When a VAT number :vatNumber is provided to the :operation address API operation */
    public function aVatNumberIsProvidedToTheAddressApiOperation(string $vatNumber, string $operation): void
    {
        $operationName = match ($operation) {
            'shop create' => 'sylius_api_shop_address_post',
            'shop update' => 'sylius_api_shop_address_put',
            'admin update' => 'sylius_api_admin_address_put',
            default => throw new \InvalidArgumentException(sprintf('Unknown address operation "%s".', $operation)),
        };
        $metadata = $this->metadataFactory->create(Address::class)->getOperation($operationName);

        $address = $this->serializer->denormalize(
            ['vatNumber' => $vatNumber],
            Address::class,
            null,
            $metadata->getDenormalizationContext() ?? [],
        );

        Assert::isInstanceOf($address, Address::class);
        $this->address = $address;
    }

    /** @Then the address VAT number should be :vatNumber */
    public function theAddressVatNumberShouldBe(string $vatNumber): void
    {
        Assert::same($this->address->getVatNumber(), $vatNumber);
    }
}
