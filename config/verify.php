<?php

declare(strict_types=1);

use LycheeVerify\Http\Middleware\VerifyProStatus;
use LycheeVerify\Http\Middleware\VerifySupporterStatus;
use LycheeVerify\Validators\ValidatePro;
use LycheeVerify\Validators\ValidateSignature;
use LycheeVerify\Validators\ValidateSupporter;
use LycheeVerify\Verify;
use LycheeVerify\VerifyServiceProvider;
use LycheeVerify\VerifyTrait;

return [
	'keygen_api_key' => env('KEYGEN_API_KEY', ''),
	'keygen_url' => env('KEYGEN_URL', 'https://keygen.lycheeorg.dev/api'),

	'validation' => [
		ValidateSupporter::class => '59ba038cd06fafb6bc1125baee96fe6ae2abfed8',
		ValidatePro::class => 'c8018dde3a346bb5143dcfe260e1b3a23d93624c',
		ValidateSignature::class => '8c1c664c1ed9a98452f5af10b1a2a69c03b81d66',
		Verify::class => '9ba0ae1640ae099c7dea7b12f9d45971d8ac111e',
		VerifySupporterStatus::class => 'e322ebdb6e0c5b10e4362123fe1576185a63a2a9',
		VerifyProStatus::class => '82952b3734db09bbe96599dcbea525b2ef982912',
		VerifyServiceProvider::class => 'def17de87c4b44fcbe512a8ff384befb683d186f',
		VerifyTrait::class => 'e9bb29b199e67bb98008037c896cfbe3d37b7cd6',
	],
];
