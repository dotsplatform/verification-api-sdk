<?php
/**
 * Description of SmsBreakerBucketDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

/**
 * SMS codes sent and confirmed in one 5-minute bucket that starts at startAt (unix timestamp).
 */
class SmsBreakerBucketDTO extends DTO
{
    protected int $startAt = 0;

    protected int $sent = 0;

    protected int $confirmed = 0;

    public function getStartAt(): int
    {
        return $this->startAt;
    }

    public function getSent(): int
    {
        return $this->sent;
    }

    public function getConfirmed(): int
    {
        return $this->confirmed;
    }
}
