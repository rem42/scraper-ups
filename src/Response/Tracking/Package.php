<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Package
{
    #[SerializedName('trackingNumber')]
    public ?string $trackingNumber = null;

    /** @var array<int, DeliveryDate> */
    #[SerializedName('deliveryDate')]
    public array $deliveryDate = [];
    #[SerializedName('deliveryTime')]
    public ?DeliveryTime $deliveryTime = null;
    #[SerializedName('deliveryInformation')]
    public ?DeliveryInformation $deliveryInformation = null;

    /** @var array<int, Activity> */
    public array $activity = [];

    /** @var array<int, Milestone> */
    public array $milestones = [];
    #[SerializedName('currentStatus')]
    public ?Status $currentStatus = null;

    /** @var array<int, PackageAddress> */
    #[SerializedName('packageAddress')]
    public array $packageAddress = [];
    public ?Weight $weight = null;
    public ?Service $service = null;

    /** @var array<int, ReferenceNumber> */
    #[SerializedName('referenceNumber')]
    public array $referenceNumber = [];
    public ?Dimension $dimension = null;
    #[SerializedName('packageCount')]
    public ?int $packageCount = null;

    /** @var array<int, AlternateTrackingNumber> */
    #[SerializedName('alternateTrackingNumber')]
    public array $alternateTrackingNumber = [];

    /**
     * UPS returns activities from the most recent to the oldest.
     */
    public function getLastActivity(): ?Activity
    {
        return $this->activity[0] ?? null;
    }

    public function isDelivered(): bool
    {
        return $this->currentStatus?->isDelivered() ?? $this->getLastActivity()?->status?->isDelivered() ?? false;
    }
}
