<?php

declare(strict_types=1);

namespace LycheeVerify\Contract;

use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

interface VerifyException extends \Throwable, HttpExceptionInterface
{
}
