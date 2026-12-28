<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Shipment
{
    #[SerializedName('inquiryNumber')]
    public ?string $inquiryNumber = null;

    /** @var array<int, Package> */
    public array $package = [];

    /** @var array<int, string> */
    #[SerializedName('userRelation')]
    public array $userRelation = [];

    /** @var array<int, Warning> */
    public array $warnings = [];
}
