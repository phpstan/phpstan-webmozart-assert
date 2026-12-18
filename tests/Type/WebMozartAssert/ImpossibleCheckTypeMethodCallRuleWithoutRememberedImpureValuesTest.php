<?php declare(strict_types = 1);

namespace PHPStan\Type\WebMozartAssert;

use function array_merge;

class ImpossibleCheckTypeMethodCallRuleWithoutRememberedImpureValuesTest extends ImpossibleCheckTypeMethodCallRuleTest
{

	public function testBug246(): void
	{
		$this->analyse([__DIR__ . '/data/bug-246.php'], [
			[
				'Call to static method Webmozart\Assert\Assert::oneOf() with int and array{\'a\', \'b\'} will always evaluate to false.',
				54,
			],
			[
				'Call to static method Webmozart\Assert\Assert::oneOf() with arguments int, array{\'a\', \'b\'} and \'message\' will always evaluate to false.',
				59,
			],
			[
				'Call to static method Webmozart\Assert\Assert::oneOf() with int and array{\'a\', \'b\'} will always evaluate to false.',
				64,
			],
			[
				'Call to static method Webmozart\Assert\Assert::oneOf() with \'a\' and array{\'a\', \'b\'} will always evaluate to true.',
				69,
			],
			[
				'Call to static method Webmozart\Assert\Assert::oneOf() with \'a\'|\'b\' and array{\'a\', \'b\'} will always evaluate to true.',
				75,
			],
		]);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return array_merge(parent::getAdditionalConfigFiles(), [
			__DIR__ . '/data/do-not-remember-possibly-impure-function-values.neon',
		]);
	}

}
