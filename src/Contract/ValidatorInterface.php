<?php

declare(strict_types=1);

namespace LycheeVerify\Contract;

/**
 * Interface to check whther a license key is valid or not.
 */
interface ValidatorInterface
{
	/**
	 * Given a license key and a verifiable string, check whether the license key is valid or not.
	 *
	 * @param string|\SensitiveParameterValue<string> $license
	 */
	public function validate(string $verifiable, string|\SensitiveParameterValue $license): bool;

	/**
	 * Defines the status granted by the Validator in case of success.
	 */
	public function grant(): Status;
}
