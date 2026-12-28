<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\UploadRequest;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PaperlessDocumentsResponse
{
    #[SerializedName('uploadResponse')]
    public ?UploadResponse $uploadResponse = null;
    public ?Response $response = null;
}
