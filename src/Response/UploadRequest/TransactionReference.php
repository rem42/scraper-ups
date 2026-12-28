<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\UploadRequest;

use Symfony\Component\Serializer\Attribute\SerializedName;

class TransactionReference
{
    #[SerializedName('customerContext')]
    public ?string $customerContext = null;
    #[SerializedName('transactionIdentifier')]
    public ?string $transactionIdentifier = null;
}
