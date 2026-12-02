<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Version;

class VersionTest extends TestCase
{
    private ?string $dir = null;

    protected function tearDown(): void
    {
        Version::reset();
        if ($this->dir) {
            $this->app->setBasePath(dirname(__DIR__));
            $this->removeDir($this->dir);
        }
        parent::tearDown();
    }

    /** A fake app root with the given files. */
    private function appRoot(array $files): void
    {
        $this->dir = sys_get_temp_dir().'/kole-version-'.uniqid();
        foreach ($files as $path => $content) {
            @mkdir(dirname($this->dir.'/'.$path), 0777, true);
            file_put_contents($this->dir.'/'.$path, $content);
        }
        $this->app->setBasePath($this->dir);
        Version::reset();
    }

    private function removeDir(string $dir): void
    {
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST) as $f) {
            $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
        }
        rmdir($dir);
    }

    public function test_text_in_the_config_is_shown_as_is(): void
    {
        config(['kole.version' => '2.3.1']);
        $this->assertSame('v2.3.1', Version::resolve());

        config(['kole.version' => 'homolog-42']);
        $this->assertSame('homolog-42', Version::resolve());
    }

    public function test_null_hides_and_the_prop_wins(): void
    {
        config(['kole.version' => null]);
        $this->assertNull(Version::resolve());
        $this->assertSame('v9.0.0', Version::resolve('9.0.0'));
        $this->assertNull(Version::resolve(false));
    }

    public function test_auto_reads_composer_then_package_json(): void
    {
        config(['kole.version' => 'auto']);
        $this->appRoot(['composer.json' => '{"name":"app"}', 'package.json' => '{"version":"1.4.0"}']);
        $this->assertSame('v1.4.0', Version::resolve());

        $this->appRoot(['composer.json' => '{"version":"2.0.0"}', 'package.json' => '{"version":"1.4.0"}']);
        $this->assertSame('v2.0.0', Version::resolve());
    }

    public function test_auto_falls_back_to_the_newest_git_tag(): void
    {
        config(['kole.version' => 'auto']);
        $this->appRoot([
            '.git/refs/tags/v1.2.0' => "abc\n",
            '.git/refs/tags/nao-e-versao' => "abc\n",
            '.git/packed-refs' => "# pack-refs\nabc refs/tags/v1.10.0\n^def\nabc refs/tags/v1.9.3\n",
        ]);
        $this->assertSame('v1.10.0', Version::resolve());
    }

    public function test_auto_without_any_source_shows_nothing(): void
    {
        config(['kole.version' => 'auto']);
        $this->appRoot(['composer.json' => '{"name":"app"}']);
        $this->assertNull(Version::resolve());
    }

    public function test_app_shell_and_login_show_the_version(): void
    {
        config(['kole.version' => '3.1.0']);

        $this->assertStringContainsString('v3.1.0', $this->render('<x-kole::app-shell>x</x-kole::app-shell>'));
        $login = $this->render('<x-kole::login-screen action="/login" />');
        $this->assertStringContainsString('kl-login-version', $login);
        $this->assertStringContainsString('v3.1.0', $login);
        $this->assertStringNotContainsString('kl-login-version', $this->render('<x-kole::login-screen action="/login" :version="false" />'));
    }
}
