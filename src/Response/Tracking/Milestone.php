<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\Tracking;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Milestone
{
    public ?string $category = null;
    public ?string $code = null;
    public ?bool $current = null;
    public ?string $description = null;
    #[SerializedName('linkedActivity')]
    public ?string $linkedActivity = null;
    public ?string $state = null;
    #[SerializedName('subMilestone')]
    public ?SubMilestone $subMilestone = null;
}
