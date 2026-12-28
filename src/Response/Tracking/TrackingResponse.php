<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Scraper\ScraperUPS\Response\Response;
use Symfony\Component\Serializer\Attribute\SerializedName;

class TrackingResponse
{
    #[SerializedName('trackResponse')]
    public ?TrackResponse $trackResponse = null;

    /** Filled when UPS returns an error payload: {"response": {"errors": [...]}} */
    public ?Response $response = null;
}
