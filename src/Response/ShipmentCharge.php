<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ShipmentCharge
{
    #[SerializedName('baseServiceCharge')]
    public ?BaseServiceCharge $baseServiceCharge = null;
    #[SerializedName('transportationCharges')]
    public ?TransportationCharge $transportationCharges = null;

    /** @var array<int, ItemizedCharge> */
    #[SerializedName('itemizedCharges')]
    public array $itemizedCharges = [];
    #[SerializedName('serviceOptionsCharges')]
    public ?ServiceOptionsCharge $serviceOptionsCharges = null;
    #[SerializedName('totalCharges')]
    public ?TotalCharge $totalCharges = null;

    public function addItemizedCharge(ItemizedCharge $itemizedCharge): self
    {
        $this->itemizedCharges[] = $itemizedCharge;

        return $this;
    }
}
