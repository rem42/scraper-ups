<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Service
{
    public ?string $code = null;
    #[SerializedName('levelCode')]
    public ?string $levelCode = null;
    public ?string $description = null;
}
