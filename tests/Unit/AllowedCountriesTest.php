<?php
/**
 * Description of AllowedCountriesTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\Tests\Unit;

use Dotsplatform\Verification\DTO\StoreAccountDTO;
use Dotsplatform\Verification\Exception\PhoneCountryNotAllowedException;
use Dotsplatform\Verification\Tests\Unit\Support\FakeHttpVerificationClient;
use Dotsplatform\Verification\VerificationType;
use PHPUnit\Framework\TestCase;

class AllowedCountriesTest extends TestCase
{
    private const ACCOUNT_ID = 'account-id';

    public function testRefusedCountryThrowsItsOwnException(): void
    {
        $client = FakeHttpVerificationClient::answering(400, [
            'message' => 'Too many attempts',
            'error_code' => 'PHONE_COUNTRY_NOT_ALLOWED',
        ]);

        $this->expectException(PhoneCountryNotAllowedException::class);
        $this->expectExceptionCode(429);

        $client->startVerification(self::ACCOUNT_ID, '+34612345678');
    }

    public function testListIsSent(): void
    {
        $this->assertSame(
            ['380', '34'],
            $this->sentSettings(['allowedPhoneCodes' => ['380', '34']])['allowedPhoneCodes'],
        );
    }

    public function testNoListSendsNothingSoTheServiceKeepsItsOwn(): void
    {
        $this->assertArrayNotHasKey('allowedPhoneCodes', $this->sentSettings([]));
    }

    public function testEmptyListIsSentSoTheServiceRemovesIt(): void
    {
        $this->assertSame('', $this->sentSettings(['allowedPhoneCodes' => []])['allowedPhoneCodes']);
    }

    private function sentSettings(array $settings): array
    {
        $client = FakeHttpVerificationClient::answering(200, []);
        $client->storeAccount(StoreAccountDTO::fromArray([
            'id' => self::ACCOUNT_ID,
            'name' => 'name',
            'lang' => 'en',
            'settings' => array_merge(['verificationType' => VerificationType::SMS], $settings),
        ]));
        parse_str((string) $client->sentRequests[0]['request']->getBody(), $body);

        return $body['settings'];
    }
}
