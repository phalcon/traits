<?php

/**
 * This file is part of the Phalcon Framework.
 *
 * (c) Phalcon Team <team@phalcon.io>
 *
 * For the full copyright and license information, please view the LICENSE.txt
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Phalcon\Tests\Unit\Helper\Str;

use Phalcon\Tests\Fixtures\Helper\Str\DirFromFileFixture;
use Phalcon\Tests\Unit\AbstractUnitTestCase;

/**
 * Tests the DirFromFile trait
 */
final class DirFromFileTraitTest extends AbstractUnitTestCase
{
    /**
     * @return array<array-key, array<array-key, mixed>>
     */
    public static function getExamples(): array
    {
        return [
            [
                'abcdef12345.jpg',
                'ab/cd/ef/12/3/',
            ],
            [
                '',
                '/',
            ],
            // multibyte: mb_substr / mb_str_split must operate on characters
            [
                'абвгде.jpg',
                'аб/вг/',
            ],
            // filesystemSafe defaults to false -> dots are preserved
            [
                'ab.cd.ef.jpg',
                'ab/.c/d./',
            ],
            // short name falls back to the first character
            [
                'XY.jpg',
                'X/',
            ],
            // short multibyte name -> first character kept intact
            [
                'я.jpg',
                'я/',
            ],
        ];
    }

    /**
     * Tests Phalcon\Traits\Support\Helper\Str\DirFromFileTrait
     *
     * @dataProvider getExamples
     *
     * @author       Phalcon Team <team@phalcon.io>
     * @since        2021-10-26
     */
    public function testHelperStrDirFromFileTrait(
        string $fileName,
        string $expected
    ): void {
        $object = new DirFromFileFixture();
        $actual = $object->dirFromFile($fileName);
        $this->assertEquals($expected, $actual);
    }

    /**
     * Tests Phalcon\Traits\Support\Helper\Str\DirFromFileTrait - filesystemSafe
     *
     * @author Phalcon Team <team@phalcon.io>
     * @since  2021-10-26
     */
    public function testHelperStrDirFromFileTraitFilesystemSafe(): void
    {
        $object = new DirFromFileFixture();

        // With filesystemSafe, dots in the computed segments become dashes
        $this->assertEquals('ab/c-/de/', $object->dirFromFile('abc.defg.jpg', true));
    }

    /**
     * Tests Phalcon\Traits\Support\Helper\Str\DirFromFileTrait - length and depth
     *
     * @issue  https://github.com/phalcon/cphalcon/issues/17842
     * @author Phalcon Team <team@phalcon.io>
     * @since  2026-12-22
     */
    public function testHelperStrDirFromFileTraitLengthAndDepth(): void
    {
        $object = new DirFromFileFixture();

        $this->assertSame(
            'us/er/-p/ro/fi/le/-1/23/',
            $object->dirFromFile('user-profile-12345')
        );
        $this->assertSame(
            'user/-pro/file/-123/',
            $object->dirFromFile('user-profile-12345', false, 4)
        );
        $this->assertSame(
            'us/er/',
            $object->dirFromFile('user-profile-12345', false, 2, 2)
        );
        $this->assertSame(
            'us/er/-p/ro/fi/le/-1/23/',
            $object->dirFromFile('user-profile-12345', false, 2, 20)
        );
        $this->assertSame(
            'user/',
            $object->dirFromFile('user-profile-12345', false, 4, 1)
        );
        $this->assertSame(
            'a/',
            $object->dirFromFile('abc', false, 4)
        );
        $this->assertSame(
            'абв/где/ё/',
            $object->dirFromFile('абвгдеёжз', false, 3)
        );
        $this->assertSame(
            'ab-/',
            $object->dirFromFile('ab.cd.ef', true, 4)
        );
    }
}
