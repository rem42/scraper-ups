<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DeliveryInformation
{
    public ?string $location = null;
    #[SerializedName('receivedBy')]
    public ?string $receivedBy = null;
    public ?Signature $signature = null;
    public ?Pod $pod = null;
    #[SerializedName('deliveryPhoto')]
    public ?DeliveryPhoto $deliveryPhoto = null;
}
