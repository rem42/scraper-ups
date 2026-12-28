<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Address
{
    #[SerializedName('addressLine1')]
    public ?string $addressLine1 = null;
    #[SerializedName('addressLine2')]
    public ?string $addressLine2 = null;
    #[SerializedName('addressLine3')]
    public ?string $addressLine3 = null;
    public ?string $city = null;
    #[SerializedName('stateProvince')]
    public ?string $stateProvince = null;
    #[SerializedName('postalCode')]
    public ?string $postalCode = null;
    #[SerializedName('countryCode')]
    public ?string $countryCode = null;
    public ?string $country = null;
}
