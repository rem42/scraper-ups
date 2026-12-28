<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class AbstractCharge
{
    #[SerializedName('currencyCode')]
    public ?string $currencyCode = null;
    #[SerializedName('monetaryValue')]
    public ?string $monetaryValue = null;
}
