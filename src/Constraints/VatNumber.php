<?php

declare(strict_types=1);

namespace FluxSE\SyliusEUVatPlugin\Constraints;

use Prometee\VIESClientBundle\Constraints\VatNumber as ViesVatNumber;
use Prometee\VIESClientBundle\Constraints\VatNumberValidator;
use Symfony\Component\Validator\Attribute\HasNamedArguments;

/**
 * Exposes named options to the Symfony 6.4 and 7.4 XML constraint loaders.
 *
 * @internal
 */
final class VatNumber extends ViesVatNumber
{
    /** @param string[]|null $groups */
    #[HasNamedArguments]
    public function __construct(?array $groups = null)
    {
        parent::__construct(groups: $groups);
    }

    public function validatedBy(): string
    {
        return VatNumberValidator::class;
    }
}
