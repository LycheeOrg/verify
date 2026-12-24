<?php

namespace LycheeVerify\Validators;

use LycheeVerify\Contract\Status;
use LycheeVerify\Contract\ValidatorInterface;

/**
 * This is the validator for supporters.
 */
class ValidateSupporter implements ValidatorInterface
{
	private string $hash;

	public function __construct(#[\SensitiveParameter] ?string $hash = null)
	{
		$this->hash = $hash ?? '22d43211b82905f659096cd219e2d6cdae7570560c653df5b42b149404d81d85';
	}

	/**
	 * Validate whether the static license key provided matches with the hash.
	 */
	public function validate(string $verifiable, string|\SensitiveParameterValue $license): bool
	{
		if ($license instanceof \SensitiveParameterValue) {
			$license = $license->getValue();
		}

		if ($license === '') {
			return false;
		}

		// We could use Hash::check here, but it is WAY too costly: 150ms per call.
		return hash('sha3-256', $license) === $this->hash;
	}

	/**
	 * If the hash passes, we grant the user the supporter edition.
	 *
	 * @return Status::SUPPORTER_EDITION
	 */
	public function grant(): Status
	{
		return Status::SUPPORTER_EDITION;
	}
}
