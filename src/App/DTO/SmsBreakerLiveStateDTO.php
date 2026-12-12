<?php
/**
 * Description of SmsBreakerLiveStateDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

/**
 * Whether the account SMS breaker blocks SMS codes right now and why.
 * sentInWindow / confirmedInWindow are counted the way the breaker judges them: over the window, and after a trip
 * only the SMS sent after it.
 */
class SmsBreakerLiveStateDTO extends DTO
{
    protected bool $enabled = true;

    protected bool $tripped = false;

    protected ?int $cooldownUntil = null;

    protected ?int $lastTripAt = null;

    protected bool $hardCapReached = false;

    protected int $sentLastHour = 0;

    protected int $maxSmsPerHour = 0;

    protected int $sentInWindow = 0;

    protected int $confirmedInWindow = 0;

    protected ?float $confirmedPercent = null;

    protected int $windowMinutes = 0;

    public static function fromArray(array $data): static
    {
        if (isset($data['confirmedPercent'])) {
            $data['confirmedPercent'] = (float) $data['confirmedPercent'];
        }

        return parent::fromArray($data);
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function isTripped(): bool
    {
        return $this->tripped;
    }

    public function getCooldownUntil(): ?int
    {
        return $this->cooldownUntil;
    }

    public function getLastTripAt(): ?int
    {
        return $this->lastTripAt;
    }

    public function isHardCapReached(): bool
    {
        return $this->hardCapReached;
    }

    public function isSmsBlocked(): bool
    {
        if ($this->tripped) {
            return true;
        }

        return $this->hardCapReached;
    }

    public function getSentLastHour(): int
    {
        return $this->sentLastHour;
    }

    public function getMaxSmsPerHour(): int
    {
        return $this->maxSmsPerHour;
    }

    public function getSentInWindow(): int
    {
        return $this->sentInWindow;
    }

    public function getConfirmedInWindow(): int
    {
        return $this->confirmedInWindow;
    }

    public function getConfirmedPercent(): ?float
    {
        return $this->confirmedPercent;
    }

    public function getWindowMinutes(): int
    {
        return $this->windowMinutes;
    }
}
