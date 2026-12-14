<?php

declare(strict_types=1);

namespace Imne\Website\Routing;

final readonly class Response
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public int $statusCode,
        public string $body = '',
        public array $headers = ['Content-Type' => 'text/html; charset=UTF-8'],
    ) {}

    public function send(): void
    {
        if (!headers_sent()) {
            http_response_code($this->statusCode);
            foreach ($this->headers as $name => $value) {
                header($name . ': ' . $value);
            }
        }

        echo $this->body;
    }
}
