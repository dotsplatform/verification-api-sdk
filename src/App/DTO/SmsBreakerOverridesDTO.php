<?php
/**
 * Description of SmsBreakerOverridesDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

/**
 * The breaker numbers an account sets for itself. Null means "use the platform-wide value".
 * The service replaces all overrides with what is sent, so always send the full form.
 */
class SmsBreakerOverridesDTO extends DTO
{
    protected ?bool $enabled = null;

    protected ?int $minConfirmedPercent = null;

    protected ?int $maxSmsPerHour = null;

    protected ?int $minSmsToJudge = null;

    protected ?int $cooldownMinutes = null;

    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }

    public function getMinConfirmedPercent(): ?int
    {
        return $this->minConfirmedPercent;
    }

    public function getMaxSmsPerHour(): ?int
    {
        return $this->maxSmsPerHour;
    }

    public function getMinSmsToJudge(): ?int
    {
        return $this->minSmsToJudge;
    }

    public function getCooldownMinutes(): ?int
    {
        return $this->cooldownMinutes;
    }
}
