<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CustomerBlock\Model\Criteria;
use Infrangible\CustomerBlock\Model\CriteriaValidator;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

/**
 * Tests the checks of entries.
 */
class CriteriaValidatorTest extends TestCase
{
    /**
     * Values are saved without spaces around them, empty ones are removed.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testValidate(): void
    {
        $saved = [];

        $criteria = $this->createCriteria(['firstname' => ' Jane', 'lastname' => 'Doe ', 'city' => 'Berlin']);
        $criteria->method('setData')->willReturnCallback(
            static function (string $fieldName, ?string $value) use (&$saved, $criteria): Criteria {
                $saved[$fieldName] = $value;

                return $criteria;
            }
        );

        (new CriteriaValidator(new Variables()))->validate($criteria);

        $this->assertSame(
            [
                'email'           => null,
                'firstname'       => 'Jane',
                'lastname'        => 'Doe',
                'street_1'        => null,
                'street_2'        => null,
                'postcode'        => null,
                'city'            => 'Berlin',
                'paypal_payer_id' => null
            ],
            $saved
        );
    }

    /**
     * Incomplete entries are rejected with a message.
     *
     * @dataProvider getInvalidValues
     *
     * @param array<string, string> $values
     * @param string $message
     *
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getInvalidValues')]
    public function testValidateInvalid(array $values, string $message): void
    {
        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessage($message);

        (new CriteriaValidator(new Variables()))->validate($this->createCriteria($values));
    }

    /**
     * Returns values and the expected messages.
     *
     * @return array<string, array{array<string, string>, string}>
     */
    public static function getInvalidValues(): array
    {
        return [
            'empty'             => [['email' => ' '], 'Please enter at least one criterion.'],
            'email'             => [['email' => 'jane'], 'Please enter a valid email address.'],
            'customer, no city' => [['firstname' => 'Jane', 'lastname' => 'Doe'], 'Please enter the first name'],
            'address, no city'  => [['street_1' => 'Main Street'], 'Please enter the street and the city.'],
            'postcode and city' => [['postcode' => '1', 'city' => 'Bonn'], 'Please enter the street and the city.'],
            'only a city'       => [['city' => 'Bonn'], 'Please enter a name or an address'],
            'long'              => [['paypal_payer_id' => str_repeat('é', 256)], 'The values can have at most']
        ];
    }

    /**
     * Creates an entry.
     *
     * @param array<string, string> $values
     *
     * @return Criteria&Stub
     */
    private function createCriteria(array $values): Criteria&Stub
    {
        $criteria = $this->createStub(Criteria::class);
        $criteria->method('getData')->willReturnCallback(
            static fn(string $fieldName): ?string => $values[$fieldName] ?? null
        );

        return $criteria;
    }
}
