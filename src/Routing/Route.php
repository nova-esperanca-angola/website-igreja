<?php

declare(strict_types=1);

namespace Imne\Website\Routing;

final readonly class Route
{
    /**
     * @param non-empty-string $name
     * @param non-empty-string $path
     * @param list<string>     $methods
     * @param non-empty-string $title
     * @param non-empty-string $description
     * @param non-empty-string $view
     */
    public function __construct(
        public string $name,
        public string $path,
        public array $methods,
        public string $title,
        public string $description,
        public string $view,
        public bool $inNav = true,
        public bool $highlight = false,
    ) {}
}
