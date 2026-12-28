<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DeliveryPhoto
{
    /** Base64 encoded image */
    public ?string $photo = null;
    #[SerializedName('isNonPostalCodeCountry')]
    public ?bool $isNonPostalCodeCountry = null;
    #[SerializedName('photoCaptureInd')]
    public ?string $photoCaptureInd = null;
    #[SerializedName('photoDispositionCode')]
    public ?string $photoDispositionCode = null;
}
