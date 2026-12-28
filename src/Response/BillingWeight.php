<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;

class BillingWeight
{
    #[SerializedName('unitOfMeasurement')]
    public ?UnitOfMeasurement $unitOfMeasurement = null;
    public ?string $weight = null;
}
