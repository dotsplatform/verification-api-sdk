<?php
/**
 * Description of VerificationAccountSettingsDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Dots\Data\DTO;

class VerificationAccountSettingsDTO extends DTO
{
    protected string $verificationType;
    protected RikkiComDTO $rikki;
    protected TelegramGatewayAccountSettingsDTO $telegram_gateway;
    protected FallbackSettingsDTO $telegramFallbackSettings;
    protected ?float $lowBalanceThreshold = null;
    /** Dialing codes without the plus. Null: not sent, the service keeps its list. Empty: every country. */
    protected ?array $allowedPhoneCodes = null;

    public static function fromArray(array $data): static
    {
        $data['rikki'] = RikkiComDTO::fromArray($data['rikki'] ?? []);
        $data['telegram_gateway'] = TelegramGatewayAccountSettingsDTO::fromArray($data['telegram_gateway'] ?? []);
        $data['telegramFallbackSettings'] = FallbackSettingsDTO::fromArray($data['telegramFallbackSettings'] ?? []);
        return parent::fromArray($data);
    }

    public function getRikki(): RikkiComDTO
    {
        return $this->rikki;
    }

    public function getTelegramGateway(): TelegramGatewayAccountSettingsDTO
    {
        return $this->telegram_gateway;
    }

    public function getVerificationType(): string
    {
        return $this->verificationType;
    }

    public function getTelegramFallbackSettings(): FallbackSettingsDTO
    {
        return $this->telegramFallbackSettings;
    }

    public function getLowBalanceThreshold(): ?float
    {
        return $this->lowBalanceThreshold;
    }

    public function getAllowedPhoneCodes(): ?array
    {
        return $this->allowedPhoneCodes;
    }
}
