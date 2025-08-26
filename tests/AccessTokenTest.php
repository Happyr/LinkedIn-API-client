<?php declare(strict_types=1);
namespace Elnino\LinkedIn\Tests;

use DateTime;
use Elnino\LinkedIn\AccessToken;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @author Tobias Nyholm
 */
#[CoversClass(AccessToken::class)]
class AccessTokenTest extends TestCase
{
    public function testToString(): void
    {
        $token = new AccessToken;
        $this->assertSame('', (string) $token);

        $token->setToken('foobar');
        $this->assertSame('foobar', (string) $token);
    }

    public function testConstructor(): void
    {
        $token = new AccessToken('foobar', 10);
        $this->assertInstanceOf('\DateTime', $token->getExpiresAt());
        $this->assertSame('foobar', $token->getToken());

        $token = new AccessToken;
        $this->assertNull($token->getExpiresAt());
        $this->assertEmpty($token->getToken());

        $token = new AccessToken(null, new DateTime('+2minutes'));
        $this->assertInstanceOf('\DateTime', $token->getExpiresAt());
    }

    public function testSetExpiresAt(): void
    {
        $token = new AccessToken;
        $token->setExpiresAt(new DateTime('+2minutes'));
        $this->assertInstanceOf('\DateTime', $token->getExpiresAt());
    }
}
