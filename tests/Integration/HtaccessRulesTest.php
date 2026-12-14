<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Integration;

use PHPUnit\Framework\TestCase;

final class HtaccessRulesTest extends TestCase
{
    private string $projectRoot;

    protected function setUp(): void
    {
        $this->projectRoot = dirname(__DIR__, 2);
    }

    public function testRootHtaccessProtectsPrivateDirectoriesAndForwardsToPublic(): void
    {
        $rootHtaccessPath = $this->projectRoot . '/.htaccess';
        self::assertFileExists($rootHtaccessPath);

        $content = (string) file_get_contents($rootHtaccessPath);

        self::assertMatchesRegularExpression('/Options\s+.*-Indexes/i', $content);
        self::assertMatchesRegularExpression('/Options\s+.*-MultiViews/i', $content);
        self::assertMatchesRegularExpression('/RewriteEngine\s+On/i', $content);
        self::assertMatchesRegularExpression('/src\|docs\|tests\|vendor/i', $content);
        self::assertMatchesRegularExpression('/resources\|node_modules/i', $content);
        self::assertMatchesRegularExpression('/package\\\.json/i', $content);
        self::assertMatchesRegularExpression('/composer\\\.json/i', $content);
        self::assertStringContainsString('.well-known', $content, 'Deve preservar .well-known para SSL Let\'s Encrypt.');
        self::assertMatchesRegularExpression('/RewriteRule\s+.*public\/\$1/i', $content);
    }

    public function testPublicHtaccessConfiguresCleanUrlsAndFrontController(): void
    {
        $publicHtaccessPath = $this->projectRoot . '/public/.htaccess';
        self::assertFileExists($publicHtaccessPath);

        $content = (string) file_get_contents($publicHtaccessPath);

        self::assertMatchesRegularExpression('/Options\s+.*-Indexes/i', $content);
        self::assertMatchesRegularExpression('/Options\s+.*-MultiViews/i', $content);
        self::assertMatchesRegularExpression('/DirectoryIndex\s+index\.php/i', $content);
        self::assertMatchesRegularExpression('/RewriteEngine\s+On/i', $content);

        // Redirecionamento 301 para remover extensao .php
        self::assertStringContainsString('THE_REQUEST', $content);
        self::assertMatchesRegularExpression('/\\\.php.*R=301/i', $content);

        // Normalizacao de trailing slash para nao-diretorios
        self::assertMatchesRegularExpression('/RewriteCond\s+%\{REQUEST_FILENAME\}\s+!-d/i', $content);
        self::assertMatchesRegularExpression('/R=301/i', $content);

        // Pass-through de arquivos estaticos reais
        self::assertMatchesRegularExpression('/RewriteCond\s+%\{REQUEST_FILENAME\}\s+!-f/i', $content);

        // Fallback para Front Controller preservando query strings
        self::assertMatchesRegularExpression('/RewriteRule\s+\^\.\*\$\s+index\.php\s+\[QSA,L\]/i', $content);

        // Bloco de Fase 7 deve estar apenas comentado para nao quebrar desenvolvimento HTTP local
        self::assertDoesNotMatchRegularExpression('/^\s*RewriteCond\s+%\{HTTPS\}\s+!=on/m', $content);
    }
}
