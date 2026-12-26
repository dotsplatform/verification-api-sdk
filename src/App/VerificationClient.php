<?php
/**
 * Description of VerificationClient.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\Verification;

use Dotsplatform\Verification\DTO\CodesCountsDTO;
use Dotsplatform\Verification\DTO\CodesCountsFiltersDTO;
use Dotsplatform\Verification\DTO\CodesDTO;
use Dotsplatform\Verification\DTO\SmsBreakerOverridesDTO;
use Dotsplatform\Verification\DTO\SmsBreakerStateDTO;
use Dotsplatform\Verification\DTO\CodesFiltersDTO;
use Dotsplatform\Verification\DTO\StartVerificationResponseDTO;
use Dotsplatform\Verification\DTO\UserDTO;
use GuzzleHttp\Exception\ClientException;
use Dotsplatform\Verification\DTO\StoreAccountDTO;
use Dotsplatform\Verification\DTO\VerificationAccountSettingsDTO;
use Dotsplatform\Verification\Exception\PhoneCountryNotAllowedException;
use Dotsplatform\Verification\Exception\TooManyVerificationAttempts;
use Dotsplatform\Verification\Exception\VerificationCodeException;
use Dotsplatform\Verification\Exception\VerificationCodeLockedException;
use Dotsplatform\Verification\Exception\VerificationHttpClientException;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Collection;
use RuntimeException;

class VerificationClient extends HttpClient
{
    private const STORE_ACCOUNT_URL_TEMPLATE = '/api/accounts';
    private const FIND_ACCOUNT_URL_TEMPLATE = '/api/accounts/%s';
    private const STORE_USER_URL_TEMPLATE = '/api/accounts/%s/users';
    private const FIND_USER_URL_TEMPLATE = '/api/accounts/%s/users/%s';
    private const START_VERIFICATION_URL_TEMPLATE = '/api/accounts/%s/verification/start';
    private const CONFIRM_URL_TEMPLATE = '/api/accounts/%s/verification/confirm';

    private const GET_VERIFICATION_CODES_TEMPLATE = '/api/accounts/%s/verification/codes';
    private const DELETE_USER_URL_TEMPLATE = '/api/accounts/%s/users/%s';
    private const CODES_COUNTS_URL_TEMPLATE = '/api/accounts/%s/verification/codes/daily-counts';
    private const SMS_BREAKER_URL_TEMPLATE = '/api/accounts/%s/sms-breaker';
    private const SMS_BREAKER_RESET_URL_TEMPLATE = '/api/accounts/%s/sms-breaker/reset';
    private const SMS_BREAKER_SETTINGS_URL_TEMPLATE = '/api/accounts/%s/sms-breaker/settings';

    private const TOO_MANY_ATTEMPTS_STATUS_CODE = 429;
    private const BAD_REQUEST_STATUS_CODE = 400;
    // The verification service answers its send limit with 400 and this message, not with 429.
    private const TOO_MANY_ATTEMPTS_MESSAGE = 'Too many attempts';

    public function storeAccount(StoreAccountDTO $dto): void
    {
        $url = $this->generateStoreAccountUrl();
        $body = [
            'id' => $dto->getId(),
            'name' => $dto->getName(),
            'lang' => $dto->getLang(),
            'settings' => $this->prepareAccountSettings($dto->getSettings()),
        ];
        try {
            $this->post($url, $body);
        } catch (ClientException) {
            return;
        }
    }

    public function findAccountSettings(string $accountId): ?VerificationAccountSettingsDTO
    {
        $url = $this->generateFindAccountUrl($accountId);
        try {
            $response = $this->get($url);
            $settings = $response['settings'] ?? [];
            return VerificationAccountSettingsDTO::fromArray($settings);
        } catch (ClientException) {
            return null;
        }
    }

    public function storeUser(UserDTO $dto): void
    {
        $url = $this->generateStoreUserUrl($dto->getAccountId());
        $body = [
            'id' => $dto->getId(),
            'phone' => $dto->getPhone(),
            'level' => $dto->getLevel(),
            'standardCode' => $dto->getStandardCode(),
        ];
        try {
            $this->post($url, $body);
        } catch (ClientException) {
            return;
        }
    }

    public function findUser(
        string $accountId,
        string $userId,
    ): ?UserDTO {
        $url = $this->generateFindUserUrl($accountId, $userId);
        try {
            $response = $this->get($url);
            return UserDTO::fromArray($response);
        } catch (ClientException) {
            return null;
        }
    }

    public function deleteUser(
        string $accountId,
        string $userId,
    ): void {
        $url = $this->generateDeleteUserUrl($accountId, $userId);
        try {
            $this->delete($url);
        } catch (ClientException) {
        }
    }

    /**
     * @param string $accountId
     * @param string $phone
     * @return StartVerificationResponseDTO
     * @throws TooManyVerificationAttempts
     * @throws PhoneCountryNotAllowedException
     * @throws GuzzleException
     */
    public function startVerification(
        string $accountId,
        string $phone,
    ): StartVerificationResponseDTO {
        $url = $this->generateStartVerificationUrl($accountId);
        $body = [
            'phone' => $phone,
        ];
        try {
            $response = $this->post($url, $body);
        } catch (VerificationHttpClientException $e) {
            if ($this->isCountryNotAllowedAnswer($e)) {
                throw new PhoneCountryNotAllowedException(
                    $e->getMessage(),
                    self::TOO_MANY_ATTEMPTS_STATUS_CODE,
                );
            }
            if ($this->isTooManyAttemptsAnswer($e)) {
                throw new TooManyVerificationAttempts(
                    $e->getMessage(),
                    self::TOO_MANY_ATTEMPTS_STATUS_CODE,
                );
            }
        } catch (ClientException) {
            throw new RuntimeException('Invalid verification response');
        }
        return StartVerificationResponseDTO::fromArray($response ?? []);
    }

    /**
     * @throws VerificationCodeLockedException too many wrong codes, a new code has to be sent
     * @throws VerificationCodeException the code is wrong or the request failed
     * @throws GuzzleException
     */
    public function confirm(
        string $accountId,
        string $phone,
        string $code
    ): void {
        $url = $this->generateConfirmUrl($accountId);
        $body = [
            'phone' => $phone,
            'code' => $code,
        ];
        try {
            $this->post($url, $body);
        } catch (VerificationHttpClientException $e) {
            if ($this->isCodeLockedAnswer($e)) {
                throw new VerificationCodeLockedException(
                    $e->getMessage(),
                    $e->getCode(),
                );
            }
            throw new VerificationCodeException(
                $e->getMessage(),
                $e->getCode(),
            );
        }
    }

    public function searchVerificationCodes(
        string $accountId,
        CodesFiltersDTO $dto,
    ): CodesDTO {
        $url = $this->generateGetVerificationCodesUrl($accountId);

        return CodesDTO::fromArray($this->get($url, [
            'json' => $dto->toArray(),
        ]) ?? []);
    }

    /**
     * Verification codes counted per day or per hour, optionally split by type and status.
     *
     * @throws GuzzleException
     */
    public function getCodesCounts(string $accountId, CodesCountsFiltersDTO $dto): CodesCountsDTO
    {
        $url = sprintf(self::CODES_COUNTS_URL_TEMPLATE, $accountId);
        $response = $this->get($url, [
            'query' => $dto->toQueryParams(),
        ]);

        return CodesCountsDTO::fromItems($response['items'] ?? []);
    }

    /**
     * The account SMS breaker: settings, live state and 5-minute buckets. Never cached by the service.
     *
     * @throws GuzzleException
     */
    public function getSmsBreakerState(string $accountId): SmsBreakerStateDTO
    {
        $url = sprintf(self::SMS_BREAKER_URL_TEMPLATE, $accountId);

        return SmsBreakerStateDTO::fromArray($this->get($url));
    }

    /**
     * SMS codes go out again at once: clears the cooldown and the counters. Returns the new state.
     *
     * @throws VerificationHttpClientException
     * @throws GuzzleException
     */
    public function resetSmsBreaker(string $accountId): SmsBreakerStateDTO
    {
        $url = sprintf(self::SMS_BREAKER_RESET_URL_TEMPLATE, $accountId);

        return SmsBreakerStateDTO::fromArray($this->post($url));
    }

    /**
     * Replaces the account's own breaker numbers; a null value means "use the platform-wide value".
     * Returns the new state.
     *
     * @throws VerificationHttpClientException
     * @throws GuzzleException
     */
    public function storeSmsBreakerSettings(string $accountId, SmsBreakerOverridesDTO $dto): SmsBreakerStateDTO
    {
        $url = sprintf(self::SMS_BREAKER_SETTINGS_URL_TEMPLATE, $accountId);

        return SmsBreakerStateDTO::fromArray($this->put($url, null, [
            'json' => $dto->toArray(),
        ]));
    }

    private function prepareAccountSettings(VerificationAccountSettingsDTO $settings): array
    {
        $data = $settings->toArray();
        // A form request drops an empty array, which the service would read as "keep the current list"
        if ($settings->getAllowedPhoneCodes() === []) {
            $data['allowedPhoneCodes'] = '';
        }

        return $data;
    }

    private function isCountryNotAllowedAnswer(VerificationHttpClientException $exception): bool
    {
        return $exception->getResponseErrorCode() === PhoneCountryNotAllowedException::ERROR_CODE;
    }

    private function isTooManyAttemptsAnswer(VerificationHttpClientException $exception): bool
    {
        if ($exception->getCode() === self::TOO_MANY_ATTEMPTS_STATUS_CODE) {
            return true;
        }
        if ($exception->getCode() !== self::BAD_REQUEST_STATUS_CODE) {
            return false;
        }

        return $exception->getResponseMessage() === self::TOO_MANY_ATTEMPTS_MESSAGE;
    }

    private function isCodeLockedAnswer(VerificationHttpClientException $exception): bool
    {
        return $exception->getResponseErrorCode() === VerificationCodeLockedException::ERROR_CODE;
    }

    private function generateStoreAccountUrl(): string
    {
        return self::STORE_ACCOUNT_URL_TEMPLATE;
    }

    private function generateFindAccountUrl(string $accountId): string
    {
        return sprintf(self::FIND_ACCOUNT_URL_TEMPLATE, $accountId);
    }

    private function generateStoreUserUrl(string $accountId): string
    {
        return sprintf(self::STORE_USER_URL_TEMPLATE, $accountId);
    }

    private function generateFindUserUrl(string $accountId, string $userId): string
    {
        return sprintf(self::FIND_USER_URL_TEMPLATE, $accountId, $userId);
    }

    private function generateDeleteUserUrl(string $accountId, string $userPhone): string
    {
        return sprintf(self::DELETE_USER_URL_TEMPLATE, $accountId, $userPhone);
    }

    private function generateStartVerificationUrl(string $accountId): string
    {
        return sprintf(self::START_VERIFICATION_URL_TEMPLATE, $accountId);
    }

    private function generateConfirmUrl(string $accountId): string
    {
        return sprintf(self::CONFIRM_URL_TEMPLATE, $accountId);
    }

    private function generateGetVerificationCodesUrl(string $accountId): string
    {
        return sprintf(self::GET_VERIFICATION_CODES_TEMPLATE, $accountId);
    }
}
