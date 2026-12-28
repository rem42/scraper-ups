<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ShipmentResult
{
    #[SerializedName('shipmentCharges')]
    public ?ShipmentCharge $shipmentCharges = null;
    #[SerializedName('billingWeight')]
    public ?BillingWeight $billingWeight = null;
    #[SerializedName('shipmentIdentificationNumber')]
    public ?string $shipmentIdentificationNumber = null;

    /** @var array<int, PackageResult> */
    #[SerializedName('packageResults')]
    public array $packageResults = [];

    public function addPackageResult(PackageResult $packageResult): self
    {
        $this->packageResults[] = $packageResult;

        return $this;
    }
}
