<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\UploadRequest;

use Symfony\Component\Serializer\Attribute\SerializedName;

class FormsHistoryDocumentId
{
    /** @var array<int, string> */
    #[SerializedName('documentID')]
    public array $documentID = [];

    public function addDocumentID(string $documentID): self
    {
        $this->documentID[] = $documentID;

        return $this;
    }
}
