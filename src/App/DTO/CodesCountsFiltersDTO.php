<?php
/**
 * Description of CodesCountsFiltersDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

/**
 * Filters of GET accounts/{id}/verification/codes/daily-counts. dateFrom / dateTo are unix timestamps.
 * Hour buckets accept at most 8 days.
 */
class CodesCountsFiltersDTO extends DTO
{
    public const BUCKET_DAY = 'day';

    public const BUCKET_HOUR = 'hour';

    protected int $dateFrom;

    protected int $dateTo;

    protected string $bucket = self::BUCKET_DAY;

    protected bool $groupByTypeAndStatus = false;

    protected ?string $type = null;

    protected ?int $status = null;

    /**
     * @return array<string, int|string>
     */
    public function toQueryParams(): array
    {
        $queryParams = [
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo,
            'bucket' => $this->bucket,
            'groupByTypeAndStatus' => (int) $this->groupByTypeAndStatus,
        ];
        if ($this->type !== null) {
            $queryParams['type'] = $this->type;
        }
        if ($this->status !== null) {
            $queryParams['status'] = $this->status;
        }

        return $queryParams;
    }

    public function getDateFrom(): int
    {
        return $this->dateFrom;
    }

    public function getDateTo(): int
    {
        return $this->dateTo;
    }

    public function getBucket(): string
    {
        return $this->bucket;
    }

    public function isGroupByTypeAndStatus(): bool
    {
        return $this->groupByTypeAndStatus;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }
}
