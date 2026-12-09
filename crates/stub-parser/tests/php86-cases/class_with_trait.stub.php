<?php

/**
 * @generate-class-entries
 */

trait TDemo {
	public const int TRAIT_CONSTANT = 5;

	public mixed $trait_property;

	public function trait_function(): bool {}
}

trait OtherTrait {}

class Demo {
	use TDemo;
	use OtherTrait;
}
