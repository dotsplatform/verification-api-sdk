<?php
/**
 * Description of PhoneCountryNotAllowedException.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\Exception;

/**
 * The account accepts code requests only for some countries and the phone is from another one. Extends
 * TooManyVerificationAttempts, so a caller that does not tell them apart refuses the request as before.
 */
class PhoneCountryNotAllowedException extends TooManyVerificationAttempts
{
    public const ERROR_CODE = 'PHONE_COUNTRY_NOT_ALLOWED';
}
