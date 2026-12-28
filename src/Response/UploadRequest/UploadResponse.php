<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\UploadRequest;

use Symfony\Component\Serializer\Attribute\SerializedName;

class UploadResponse
{
    public ?Response $response = null;
    #[SerializedName('formsHistoryDocumentID')]
    public ?FormsHistoryDocumentId $formsHistoryDocumentID = null;
}
