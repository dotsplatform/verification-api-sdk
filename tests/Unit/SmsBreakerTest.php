<?php
/**
 * Description of SmsBreakerTest.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\Tests\Unit;

use Dotsplatform\Verification\DTO\CodesCountsFiltersDTO;
use Dotsplatform\Verification\DTO\SmsBreakerOverridesDTO;
use Dotsplatform\Verification\Tests\Unit\Support\FakeHttpVerificationClient;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

class SmsBreakerTest extends TestCase
{
    private const ACCOUNT_ID = 'account-id';

    public function testReadsTheSmsBreakerState(): void
    {
        $client = FakeHttpVerificationClient::answering(200, $this->makeStateAnswer());

        $state = $client->getSmsBreakerState(self::ACCOUNT_ID);

        $request = $this->getSentRequest($client);
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/api/accounts/account-id/sms-breaker', $request->getUri()->getPath());
        $this->assertSame(40, $state->getSettings()->getMaxSmsPerHour()->getIntValue());
        $this->assertSame(100, $state->getSettings()->getMaxSmsPerHour()->getGlobalValue());
        $this->assertTrue($state->getSettings()->getMaxSmsPerHour()->isSetForAccount());
        $this->assertFalse($state->getSettings()->getCooldownMinutes()->isSetForAccount());
        $this->assertTrue($state->getState()->isTripped());
        $this->assertTrue($state->getState()->isSmsBlocked());
        $this->assertSame(1765540800, $state->getState()->getCooldownUntil());
        $this->assertSame(75.0, $state->getState()->getConfirmedPercent());
        $this->assertCount(2, $state->getBuckets());
        $this->assertSame(3, $state->getBuckets()[1]->getSent());
    }

    public function testResetPostsAndReturnsTheNewState(): void
    {
        $client = FakeHttpVerificationClient::answering(200, $this->makeStateAnswer());

        $client->resetSmsBreaker(self::ACCOUNT_ID);

        $request = $this->getSentRequest($client);
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/api/accounts/account-id/sms-breaker/reset', $request->getUri()->getPath());
    }

    public function testStoresOverridesAsJsonWithNulls(): void
    {
        $client = FakeHttpVerificationClient::answering(200, $this->makeStateAnswer());

        $client->storeSmsBreakerSettings(self::ACCOUNT_ID, SmsBreakerOverridesDTO::fromArray([
            'enabled' => false,
            'maxSmsPerHour' => 40,
        ]));

        $request = $this->getSentRequest($client);
        $this->assertSame('PUT', $request->getMethod());
        $this->assertSame('/api/accounts/account-id/sms-breaker/settings', $request->getUri()->getPath());
        $this->assertSame([
            'enabled' => false,
            'minConfirmedPercent' => null,
            'maxSmsPerHour' => 40,
            'minSmsToJudge' => null,
            'cooldownMinutes' => null,
        ], json_decode((string) $request->getBody(), true));
    }

    public function testReadsCodesCountsByHour(): void
    {
        $client = FakeHttpVerificationClient::answering(200, ['items' => [
            ['date' => '2026-12-11 19:00', 'bucketStart' => 1765479600, 'type' => 'sms', 'status' => 10, 'count' => 7],
        ]]);

        $counts = $client->getCodesCounts(self::ACCOUNT_ID, CodesCountsFiltersDTO::fromArray([
            'dateFrom' => 1765400000,
            'dateTo' => 1765486400,
            'bucket' => CodesCountsFiltersDTO::BUCKET_HOUR,
            'groupByTypeAndStatus' => true,
            'type' => 'sms',
        ]));

        $request = $this->getSentRequest($client);
        $this->assertSame('/api/accounts/account-id/verification/codes/daily-counts', $request->getUri()->getPath());
        parse_str($request->getUri()->getQuery(), $query);
        $this->assertSame([
            'dateFrom' => '1765400000',
            'dateTo' => '1765486400',
            'bucket' => 'hour',
            'groupByTypeAndStatus' => '1',
            'type' => 'sms',
        ], $query);
        $this->assertCount(1, $counts);
        $this->assertSame(7, $counts->first()->getCount());
        $this->assertSame(10, $counts->first()->getStatus());
    }

    private function getSentRequest(FakeHttpVerificationClient $client): RequestInterface
    {
        $this->assertCount(1, $client->sentRequests);

        return $client->sentRequests[0]['request'];
    }

    /**
     * @return array<string, mixed>
     */
    private function makeStateAnswer(): array
    {
        return [
            'settings' => [
                'enabled' => ['value' => true, 'globalValue' => true, 'source' => 'global'],
                'minConfirmedPercent' => ['value' => 10, 'globalValue' => 10, 'source' => 'global'],
                'maxSmsPerHour' => ['value' => 40, 'globalValue' => 100, 'source' => 'account'],
                'minSmsToJudge' => ['value' => 30, 'globalValue' => 30, 'source' => 'global'],
                'cooldownMinutes' => ['value' => 120, 'globalValue' => 120, 'source' => 'global'],
                'windowMinutes' => ['value' => 360, 'globalValue' => 360, 'source' => 'global'],
            ],
            'state' => [
                'enabled' => true,
                'tripped' => true,
                'cooldownUntil' => 1765540800,
                'lastTripAt' => 1765533600,
                'hardCapReached' => false,
                'sentLastHour' => 12,
                'maxSmsPerHour' => 40,
                'sentInWindow' => 40,
                'confirmedInWindow' => 30,
                'confirmedPercent' => 75,
                'windowMinutes' => 360,
            ],
            'bucketSeconds' => 300,
            'buckets' => [
                ['startAt' => 1765533300, 'sent' => 2, 'confirmed' => 1],
                ['startAt' => 1765533600, 'sent' => 3, 'confirmed' => 0],
            ],
        ];
    }
}
