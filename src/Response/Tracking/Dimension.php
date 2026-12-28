<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Dimension
{
    public ?string $height = null;
    public ?string $length = null;
    public ?string $width = null;
    #[SerializedName('unitOfDimension')]
    public ?string $unitOfDimension = null;
}
