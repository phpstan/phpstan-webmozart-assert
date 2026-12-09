<?php declare(strict_types = 1);

namespace PHPStan\Type\WebMozartAssert;

use Composer\InstalledVersions;
use PHPStan\Testing\TypeInferenceTestCase;
use function version_compare;

class StubFilesTest extends TypeInferenceTestCase
{

	/** @return mixed[] */
	public static function dataFileAsserts(): iterable
	{
		$assertVersion = InstalledVersions::getVersion('webmozart/assert');
		if ($assertVersion === null || version_compare($assertVersion, '2.0.0', '<')) {
			// isMap() and isNonEmptyMap() return the array since 2.0
			return [];
		}

		yield from self::gatherAssertTypes(__DIR__ . '/data/map-2.x.php');
	}

	/**
	 * @dataProvider dataFileAsserts
	 * @param mixed ...$args
	 */
	public function testFileAsserts(
		string $assertType,
		string $file,
		...$args
	): void
	{
		$this->assertFileAsserts($assertType, $file, ...$args);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../../extension.neon',
		];
	}

}
