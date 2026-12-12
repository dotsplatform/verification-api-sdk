<?php
/**
 * Description of SmsBreakerSettingDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

/**
 * One breaker number: the value in force for the account, the platform-wide value and where the value comes from.
 */
class SmsBreakerSettingDTO extends DTO
{
    public const SOURCE_GLOBAL = 'global';

    public const SOURCE_ACCOUNT = 'account';

    protected int|bool $value = 0;

    protected int|bool $globalValue = 0;

    protected string $source = self::SOURCE_GLOBAL;

    public function getValue(): int|bool
    {
        return $this->value;
    }

    public function getIntValue(): int
    {
        return (int) $this->value;
    }

    public function getBoolValue(): bool
    {
        return (bool) $this->value;
    }

    public function getGlobalValue(): int|bool
    {
        return $this->globalValue;
    }

    public function getSource(): string
    {
        return $this->source;
    }

    public function isSetForAccount(): bool
    {
        return $this->source === self::SOURCE_ACCOUNT;
    }
}
