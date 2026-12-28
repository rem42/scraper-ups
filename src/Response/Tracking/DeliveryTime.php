<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DeliveryTime
{
    /** Format: His */
    #[SerializedName('startTime')]
    public ?string $startTime = null;

    /** Format: His */
    #[SerializedName('endTime')]
    public ?string $endTime = null;

    /** EOD: end of day, CMT: commit time, EDW: estimated delivery window, CDW: confirmed delivery window, IDW: imminent delivery window, DEL: delivered */
    public ?string $type = null;
}
