<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * SupportedVersionsParityTest class.
 *
 * Guards that the supported Laravel majors are the same in composer.json
 * (canonical), the Testbench constraint and the README compatibility table.
 *
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
class SupportedVersionsParityTest extends TestCase
{

    public function test_supported_majors_are_identical_across_mirrors()
    {
        $composer = $this->composer();
        $canonical = $this->majors($composer['require']['laravel/framework']);

        $this->assertSame([10, 11, 12, 13], $canonical);
        $this->assertSame($canonical, $this->majors($composer['require']['illuminate/support']));
        $this->assertSame($canonical, array_map(function ($m) {
            return $m + 2;
        }, $this->majors($composer['require-dev']['orchestra/testbench'])));
        $this->assertSame($canonical, array_keys($this->readmeTable()));
    }

    public function test_unsupported_majors_appear_nowhere()
    {
        $composer = $this->composer();
        $constraints = [
            $composer['require']['laravel/framework'],
            $composer['require']['illuminate/support'],
        ];
        foreach ($constraints as $constraint) {
            $this->assertNotContains(8, $this->majors($constraint));
            $this->assertNotContains(9, $this->majors($constraint));
        }
        $this->assertArrayNotHasKey(8, $this->readmeTable());
        $this->assertArrayNotHasKey(9, $this->readmeTable());
    }

    public function test_php_floor_matches_the_lowest_readme_php()
    {
        $table = $this->readmeTable();
        foreach ($this->majors($this->composer()['require']['laravel/framework']) as $major) {
            $this->assertArrayHasKey($major, $table);
            $this->assertMatchesRegularExpression('/^\d+\.\d+$/', $table[$major]);
        }

        $min = min(array_map('floatval', $table));
        $this->assertSame('^' . number_format($min, 1), $this->composer()['require']['php']);
    }

    /**
     * @return array
     */
    protected function composer()
    {
        return json_decode(file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true);
    }

    /**
     * @param  string $constraint
     * @return int[]
     */
    protected function majors($constraint)
    {
        $majors = [];
        foreach (preg_split('/\s*\|\|?\s*/', trim($constraint)) as $alternative) {
            // Fail closed: any alternative that is not a caret "^N.M" is a test failure.
            $this->assertSame(
                1,
                preg_match('/^\^(\d+)\.\d+$/', $alternative, $m),
                "Unparseable constraint alternative '{$alternative}' in '{$constraint}'"
            );
            $majors[] = (int) $m[1];
        }

        return $majors;
    }

    /**
     * Maps each Laravel major in the README table to its PHP minimum.
     *
     * @return array
     */
    protected function readmeTable()
    {
        $readme = file_get_contents(dirname(__DIR__, 2) . '/README.md');
        $this->assertSame(1, preg_match('/^## Compatibility\s*$/m', $readme, $h, PREG_OFFSET_CAPTURE));
        $section = substr($readme, $h[0][1] + strlen($h[0][0]));

        $table = [];
        $inTable = false;
        foreach (preg_split('/\R/', $section) as $line) {
            $line = trim($line);
            if (!$inTable) {
                if ($line === '') {
                    continue;
                }
                $inTable = true; // header row
                $this->assertSame('|', $line[0], 'Compatibility section must start with a table');
                continue;
            }
            if ($line === '' || $line[0] !== '|') {
                break;
            }
            if (preg_match('/^\|\s*-+\s*\|\s*-+\s*\|$/', $line)) {
                continue;
            }
            // Fail closed: every body row must be "| N.x | X.Y+ |".
            $this->assertSame(
                1,
                preg_match('/^\|\s*(\d+)\.x\s*\|\s*(\d+\.\d+)\+\s*\|$/', $line, $row),
                "Unparseable README compatibility row '{$line}'"
            );
            $table[(int) $row[1]] = $row[2];
        }

        return $table;
    }

}
