<?php

namespace Tests\Unit;

use App\Rules\ValidSriLankanId;
use App\Support\SriLankanIdentity;
use App\Support\SriLankanPhone;
use PHPUnit\Framework\TestCase;

class SriLankanIdentityTest extends TestCase
{
    public function test_name_with_initials(): void
    {
        $this->assertSame('O. S. Hettiwana', SriLankanIdentity::nameWithInitials('Oshen Sathsara Hettiwana'));
        $this->assertSame('O. S. Hettiwana', SriLankanIdentity::nameWithInitials('  oshen   sathsara hettiwana '));
        $this->assertSame('Hettiwana', SriLankanIdentity::nameWithInitials('Hettiwana'));
        $this->assertNull(SriLankanIdentity::nameWithInitials('   '));
    }

    public function test_old_nic_male(): void
    {
        $info = SriLankanIdentity::parseNic('853400937V');
        $this->assertSame('1985-12-05', $info['date_of_birth']);
        $this->assertSame('Male', $info['gender']);
        $this->assertSame('old', $info['format']);
    }

    public function test_old_nic_female(): void
    {
        $info = SriLankanIdentity::parseNic('925601234v');
        $this->assertSame('1992-02-29', $info['date_of_birth']);
        $this->assertSame('Female', $info['gender']);
    }

    public function test_new_nic(): void
    {
        $info = SriLankanIdentity::parseNic('199803201234');
        $this->assertSame('1998-02-01', $info['date_of_birth']);
        $this->assertSame('Male', $info['gender']);
        $this->assertSame('new', $info['format']);

        $female = SriLankanIdentity::parseNic('200056001234');
        $this->assertSame('2000-02-29', $female['date_of_birth']);
        $this->assertSame('Female', $female['gender']);
    }

    public function test_invalid_nic(): void
    {
        $this->assertNull(SriLankanIdentity::parseNic('N1234567'));
        $this->assertNull(SriLankanIdentity::parseNic('853700937V'));
        $this->assertNull(SriLankanIdentity::parseNic('199906001234')); // Feb 29 in non-leap year
    }

    public function test_id_normalization_and_validation_rules(): void
    {
        $this->assertSame('853400937V', SriLankanIdentity::normalizeId(' 853400937v '));
        $this->assertSame('N1234567', SriLankanIdentity::normalizeId(' n1234567 '));
        $this->assertSame('nic', SriLankanIdentity::detectIdType('853400937V'));
        $this->assertSame('nic', SriLankanIdentity::detectIdType('200056001234'));
        $this->assertSame('passport', SriLankanIdentity::detectIdType('N1234567'));
        $this->assertSame('Mr', SriLankanIdentity::suggestTitleFromGender('Male'));
        $this->assertSame('Ms', SriLankanIdentity::suggestTitleFromGender('Female'));
        $this->assertNull(SriLankanIdentity::suggestTitleFromGender('Other'));

        $check = function (ValidSriLankanId $rule, string $value): ?string {
            $error = null;
            $rule->validate('id', $value, function (string $message) use (&$error): void {
                $error = $message;
            });

            return $error;
        };

        $nicRule = new ValidSriLankanId(ValidSriLankanId::MODE_NIC);
        $this->assertNull($check($nicRule, '853400937v'));
        $this->assertNull($check($nicRule, '925601234X'));
        $this->assertNull($check($nicRule, '200056001234'));
        $this->assertNotNull($check($nicRule, 'N1234567'));
        $this->assertNotNull($check($nicRule, '19980320123')); // 11 digits
        $this->assertNotNull($check($nicRule, '199906001234')); // invalid Feb 29

        $passportRule = new ValidSriLankanId(ValidSriLankanId::MODE_PASSPORT);
        $this->assertNull($check($passportRule, ' n1234567 '));
        $this->assertNull($check($passportRule, 'AB1234567'));
        $this->assertNotNull($check($passportRule, '123'));
        $this->assertNotNull($check($passportRule, 'ABCDEF')); // no digits

        $eitherRule = new ValidSriLankanId(ValidSriLankanId::MODE_NIC_OR_PASSPORT);
        $this->assertNull($check($eitherRule, '853400937V'));
        $this->assertNull($check($eitherRule, 'N1234567'));
        $this->assertNotNull($check($eitherRule, '12345'));
    }

    public function test_sri_lankan_phone_normalization_for_tel_and_whatsapp(): void
    {
        $cases = [
            '077 123 4567' => ['tel:+94771234567', 'https://wa.me/94771234567'],
            '+94 77-123-4567' => ['tel:+94771234567', 'https://wa.me/94771234567'],
            '940771234567' => ['tel:+94771234567', 'https://wa.me/94771234567'],
            '+94 (0)77 123 4567' => ['tel:+94771234567', 'https://wa.me/94771234567'],
            '0094 071 234 5678' => ['tel:+94712345678', 'https://wa.me/94712345678'],
            '771234567' => ['tel:+94771234567', 'https://wa.me/94771234567'],
            '035 222 1234' => ['tel:+94352221234', 'https://wa.me/94352221234'],
            '+44 7700 900123' => ['tel:+447700900123', 'https://wa.me/447700900123'],
        ];

        foreach ($cases as $input => [$expectedTel, $expectedWa]) {
            $this->assertSame($expectedTel, SriLankanPhone::telUrl($input), "telUrl failed for: {$input}");
            $this->assertSame($expectedWa, SriLankanPhone::whatsappUrl($input), "whatsappUrl failed for: {$input}");
            $this->assertStringNotContainsString('wa.me/940', (string) SriLankanPhone::whatsappUrl($input));
        }

        $this->assertNull(SriLankanPhone::telUrl(''));
        $this->assertNull(SriLankanPhone::whatsappUrl('N/A'));
        $this->assertNull(SriLankanPhone::quickActionLinksHtml(null));

        $html = (string) SriLankanPhone::quickActionLinksHtml('077 123 4567', '071 999 8888');
        $this->assertStringContainsString('href="tel:+94771234567"', $html);
        $this->assertStringContainsString('href="https://wa.me/94719998888"', $html);
    }
}
