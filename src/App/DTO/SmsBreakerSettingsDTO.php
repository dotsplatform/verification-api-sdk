<?php
/**
 * Description of SmsBreakerSettingsDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

class SmsBreakerSettingsDTO extends DTO
{
    protected SmsBreakerSettingDTO $enabled;

    protected SmsBreakerSettingDTO $minConfirmedPercent;

    protected SmsBreakerSettingDTO $maxSmsPerHour;

    protected SmsBreakerSettingDTO $minSmsToJudge;

    protected SmsBreakerSettingDTO $cooldownMinutes;

    protected SmsBreakerSettingDTO $windowMinutes;

    public static function fromArray(array $data): static
    {
        foreach (static::getProperties() as $settingName) {
            $data[$settingName] = $data[$settingName] ?? [];
        }

        return parent::fromArray($data);
    }

    public function getEnabled(): SmsBreakerSettingDTO
    {
        return $this->enabled;
    }

    public function getMinConfirmedPercent(): SmsBreakerSettingDTO
    {
        return $this->minConfirmedPercent;
    }

    public function getMaxSmsPerHour(): SmsBreakerSettingDTO
    {
        return $this->maxSmsPerHour;
    }

    public function getMinSmsToJudge(): SmsBreakerSettingDTO
    {
        return $this->minSmsToJudge;
    }

    public function getCooldownMinutes(): SmsBreakerSettingDTO
    {
        return $this->cooldownMinutes;
    }

    public function getWindowMinutes(): SmsBreakerSettingDTO
    {
        return $this->windowMinutes;
    }
}
