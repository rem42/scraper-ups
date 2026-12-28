<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Response
{
    #[SerializedName('responseStatus')]
    public ?ResponseStatus $responseStatus = null;
    #[SerializedName('transactionReference')]
    public ?string $transactionReference = null;

    /** @var array<int, Error> */
    public array $errors = [];

    public function addError(Error $error): self
    {
        $this->errors[] = $error;

        return $this;
    }
}
