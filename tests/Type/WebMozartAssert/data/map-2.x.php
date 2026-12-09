<?php declare(strict_types = 1);

namespace WebmozartAssertMap2x;

use Webmozart\Assert\Assert;
use function PHPStan\Testing\assertType;

class Foo
{

	/**
	 * @param mixed $a
	 * @param mixed $b
	 */
	public function returnTypes($a, $b): void
	{
		assertType('array<string, mixed>', Assert::isMap($a));
		assertType('non-empty-array<string, mixed>', Assert::isNonEmptyMap($b));
	}

}
