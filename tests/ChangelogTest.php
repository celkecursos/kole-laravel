<?php

namespace Celke\Kole\Tests;

/** CHANGELOG.md is the original (English); the pt-BR and es files are translations that keep up with it. */
class ChangelogTest extends TestCase
{
    /** @return array<string, list<string>> each version (## x.y.z) → the number of its items */
    private function outline(string $file): array
    {
        $text = (string) file_get_contents(__DIR__.'/../'.$file);
        $outline = [];
        $version = null;
        foreach (preg_split('/\R/', $text) as $line) {
            if (preg_match('/^## (\d+\.\d+\.\d+)/', $line, $m)) {
                $version = $m[1];
                $outline[$version] = 0;
            } elseif ($version && preg_match('/^\s*- /', $line)) {
                $outline[$version]++;
            }
        }

        return $outline;
    }

    public function test_translations_have_the_same_versions_and_items_as_the_original(): void
    {
        $original = $this->outline('CHANGELOG.md');
        $this->assertNotEmpty($original);

        foreach (['CHANGELOG.pt-BR.md', 'CHANGELOG.es.md'] as $translation) {
            $this->assertSame($original, $this->outline($translation), "{$translation} is behind CHANGELOG.md");
        }
    }
}
