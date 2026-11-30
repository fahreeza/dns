<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class HttpData implements JsonSerializable
{
    /** @param string[] $redirects */
    public function __construct(
        public string $domain,
        public ?string $url = null,
        public ?int $statusCode = null,
        public ?string $statusText = null,
        public ?string $httpVersion = null,
        public array $redirects = [],
        public ?string $server = null,
        public ?string $contentType = null,
        public ?string $compression = null,
        public ?bool $hsts = null,
        public ?string $hstsValue = null,
        public ?string $poweredBy = null,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'domain' => $this->domain,
            'url' => $this->url,
            'status_code' => $this->statusCode,
            'status_text' => $this->statusText,
            'http_version' => $this->httpVersion,
            'redirects' => $this->redirects,
            'redirect_count' => count($this->redirects),
            'server' => $this->server,
            'content_type' => $this->contentType,
            'compression' => $this->compression,
            'hsts' => $this->hsts,
            'hsts_value' => $this->hstsValue,
            'powered_by' => $this->poweredBy,
        ];
    }

    public static function empty(string $domain): self
    {
        return new self(domain: $domain);
    }
}
