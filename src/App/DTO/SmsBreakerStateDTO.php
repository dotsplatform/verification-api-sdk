<?php
/**
 * Description of SmsBreakerStateDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

/**
 * GET accounts/{id}/sms-breaker: settings, live state and 5-minute buckets (oldest first).
 */
class SmsBreakerStateDTO extends DTO
{
    protected SmsBreakerSettingsDTO $settings;

    protected SmsBreakerLiveStateDTO $state;

    protected int $bucketSeconds = 300;

    /**
     * @var list<SmsBreakerBucketDTO>
     */
    protected array $buckets = [];

    public static function fromArray(array $data): static
    {
        $data['settings'] = $data['settings'] ?? [];
        $data['state'] = $data['state'] ?? [];
        $data['buckets'] = self::makeBuckets($data['buckets'] ?? []);

        return parent::fromArray($data);
    }

    public function getSettings(): SmsBreakerSettingsDTO
    {
        return $this->settings;
    }

    public function getState(): SmsBreakerLiveStateDTO
    {
        return $this->state;
    }

    public function getBucketSeconds(): int
    {
        return $this->bucketSeconds;
    }

    /**
     * @return list<SmsBreakerBucketDTO>
     */
    public function getBuckets(): array
    {
        return $this->buckets;
    }

    /**
     * @param array<mixed> $bucketsData
     *
     * @return list<SmsBreakerBucketDTO>
     */
    private static function makeBuckets(array $bucketsData): array
    {
        $buckets = [];
        foreach ($bucketsData as $bucketData) {
            if (! is_array($bucketData)) {
                continue;
            }
            $buckets[] = SmsBreakerBucketDTO::fromArray($bucketData);
        }

        return $buckets;
    }
}
