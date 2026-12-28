<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PackageAddress
{
    /** ORIGIN or DESTINATION */
    public ?string $type = null;
    public ?string $name = null;
    #[SerializedName('attentionName')]
    public ?string $attentionName = null;
    public ?Address $address = null;
}
