<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Weight
{
    #[SerializedName('unitOfMeasurement')]
    public ?string $unitOfMeasurement = null;
    public ?string $weight = null;
}
