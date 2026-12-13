<?php
/**
 * Description of CodeCountDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

/**
 * One row of the codes counts: a day ("Y-m-d") or an hour ("Y-m-d H:00") bucket, optionally split by type and status.
 */
class CodeCountDTO extends DTO
{
    protected string $date = '';

    protected int $bucketStart = 0;

    protected ?string $type = null;

    protected ?int $status = null;

    protected int $count = 0;

    public function getDate(): string
    {
        return $this->date;
    }

    public function getBucketStart(): int
    {
        return $this->bucketStart;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function getCount(): int
    {
        return $this->count;
    }
}
