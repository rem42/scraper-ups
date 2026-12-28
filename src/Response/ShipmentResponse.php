<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ShipmentResponse
{
    public ?Response $response = null;
    #[SerializedName('shipmentResults')]
    public ?ShipmentResult $shipmentResults = null;

    /** @hack This is a hack to get the response of the shipment */
    #[SerializedName('shipmentResponse')]
    public ?self $shipmentResponse = null;
}
