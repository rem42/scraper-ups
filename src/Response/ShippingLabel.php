<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ShippingLabel
{
    #[SerializedName('imageFormat')]
    public ?ImageFormat $imageFormat = null;
    #[SerializedName('graphicImage')]
    public ?string $graphicImage = null;
}
