<?php declare(strict_types = 1);

namespace WebmozartAssertBug246;

use Webmozart\Assert\Assert;

class Foo
{

	private const ALLOWED = ['a', 'b'];

	/** @var string */
	public $property = 'c';

	public function getValue(): string
	{
		return 'c';
	}

	public function getFoo(): self
	{
		return $this;
	}

	/** @return list<string> */
	public static function getAllowed(): array
	{
		return ['a', 'b'];
	}

	public function callAsValue(): void
	{
		Assert::oneOf($this->getValue(), self::ALLOWED);
	}

	public function callInsideValue(): void
	{
		Assert::oneOf($this->getFoo()->property, self::ALLOWED);
	}

	public function callAsHaystack(string $value): void
	{
		Assert::inArray($value, self::getAllowed());
	}

	public function variablesOnly(string $value): void
	{
		$allowed = self::getAllowed();
		Assert::inArray($value, $allowed);
	}

	public function alwaysFalse(int $value): void
	{
		Assert::oneOf($value, self::ALLOWED);
	}

	public function alwaysFalseWithMessage(int $value): void
	{
		Assert::oneOf($value, self::ALLOWED, 'message');
	}

	public function alwaysFalseWithLiteralArray(int $value): void
	{
		Assert::oneOf($value, ['a', 'b']);
	}

	public function alwaysTrue(): void
	{
		Assert::oneOf('a', self::ALLOWED);
	}

	public function repeated(string $value): void
	{
		Assert::oneOf($value, ['a', 'b']);
		Assert::oneOf($value, ['a', 'b']);
	}

}
