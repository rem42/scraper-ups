<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PackageResult
{
    #[SerializedName('trackingNumber')]
    public ?string $trackingNumber = null;
    #[SerializedName('serviceOptionsCharges')]
    public ?ServiceOptionsCharge $serviceOptionsCharges = null;
    #[SerializedName('shippingLabel')]
    public ?ShippingLabel $shippingLabel = null;
}
