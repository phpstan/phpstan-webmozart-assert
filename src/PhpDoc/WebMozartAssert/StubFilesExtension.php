<?php declare(strict_types = 1);

namespace PHPStan\PhpDoc\WebMozartAssert;

use Composer\InstalledVersions;
use OutOfBoundsException;
use PHPStan\PhpDoc\StubFilesExtension as BaseStubFilesExtension;
use function class_exists;
use function version_compare;

class StubFilesExtension implements BaseStubFilesExtension
{

	public function getFiles(): array
	{
		return self::getFilesForVersion(self::getInstalledVersion());
	}

	/**
	 * @return list<string>
	 */
	public static function getFilesForVersion(?string $assertVersion): array
	{
		$stubsDirectory = __DIR__ . '/../../../stubs';

		if ($assertVersion === null) {
			return [$stubsDirectory . '/Assert.stub'];
		}

		// isMap() and isNonEmptyMap() accept mixed in 1.x
		if (version_compare($assertVersion, '2.0.0', '<')) {
			return [];
		}

		// isMap() accepts mixed again since 2.1.0, isNonEmptyMap() still declares array<string, T> $array
		if (version_compare($assertVersion, '2.1.0', '<')) {
			return [$stubsDirectory . '/Assert-2.0.stub'];
		}

		return [$stubsDirectory . '/Assert-2.1.stub'];
	}

	private static function getInstalledVersion(): ?string
	{
		if (!class_exists(InstalledVersions::class)) {
			return null;
		}

		try {
			return InstalledVersions::getVersion('webmozart/assert');
		} catch (OutOfBoundsException $e) {
			return null;
		}
	}

}
