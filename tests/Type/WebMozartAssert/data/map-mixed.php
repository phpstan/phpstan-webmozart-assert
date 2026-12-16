<?php declare(strict_types = 1);

namespace WebmozartAssertMapMixed;

use Webmozart\Assert\Assert;

class Foo
{

	/**
	 * @param mixed $a
	 * @param mixed $b
	 */
	public function acceptsMixed($a, $b): void
	{
		Assert::isMap($a);
		Assert::isNonEmptyMap($b);
	}

}
