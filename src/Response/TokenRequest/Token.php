<?php

declare(strict_types=1);

namespace Scraper\ScraperUPS\Response\TokenRequest;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Token
{
    #[SerializedName('tokenType')]
    public ?string $tokenType = null;
    #[SerializedName('issuedAt')]
    public ?int $issuedAt = null;
    #[SerializedName('clientId')]
    public ?string $clientId = null;
    #[SerializedName('accessToken')]
    public ?string $accessToken = null;
    #[SerializedName('expiresIn')]
    public ?int $expiresIn = null;
    public ?string $status = null;
    public ?Response $response = null;
}
