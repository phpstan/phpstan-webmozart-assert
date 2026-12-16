<?php declare(strict_types = 1);

namespace PHPStan\PhpDoc\WebMozartAssert;

use Composer\InstalledVersions;
use PHPUnit\Framework\TestCase;
use function array_map;
use function basename;

class StubFilesExtensionTest extends TestCase
{

	/**
	 * @return iterable<string, array{string|null, list<string>}>
	 */
	public static function dataFilesForVersion(): iterable
	{
		yield 'unknown version' => [null, ['Assert.stub']];
		yield '1.12.1' => ['1.12.1.0', []];
		yield '2.0.0' => ['2.0.0.0', ['Assert-2.0.stub']];
		yield '2.0.x-dev' => ['2.0.9999999.9999999-dev', ['Assert-2.0.stub']];
		yield '2.1.0' => ['2.1.0.0', ['Assert-2.1.stub']];
		yield '2.6.0' => ['2.6.0.0', ['Assert-2.1.stub']];
	}

	/**
	 * @dataProvider dataFilesForVersion
	 * @param list<string> $expectedFiles
	 */
	public function testFilesForVersion(?string $assertVersion, array $expectedFiles): void
	{
		$files = StubFilesExtension::getFilesForVersion($assertVersion);

		self::assertSame($expectedFiles, array_map(static fn (string $file): string => basename($file), $files));
		foreach ($files as $file) {
			self::assertFileExists($file);
		}
	}

	public function testFilesForInstalledVersion(): void
	{
		self::assertSame(
			StubFilesExtension::getFilesForVersion(InstalledVersions::getVersion('webmozart/assert')),
			(new StubFilesExtension())->getFiles(),
		);
	}

}
