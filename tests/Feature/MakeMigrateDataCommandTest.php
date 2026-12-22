<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Jlorente\DataMigrations\Tests\TestCase;

/**
 * MakeMigrateDataCommandTest class.
 *
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
class MakeMigrateDataCommandTest extends TestCase
{

    /**
     * @var array
     */
    protected $before = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->before = $this->files();
    }

    protected function tearDown(): void
    {
        foreach (array_diff($this->files(), $this->before) as $file) {
            @unlink($file);
        }

        parent::tearDown();
    }

    public function test_make_creates_the_file_in_the_default_directory()
    {
        $this->assertSame(0, Artisan::call('make:data-migration', ['name' => 'create_example_data']));

        $created = array_values(array_diff($this->files(), $this->before));
        $this->assertCount(1, $created);
        $this->assertStringEndsWith('_create_example_data.php', $created[0]);
    }

    /**
     * @return array
     */
    protected function files()
    {
        return glob(database_path('migrations_data') . '/*.php') ?: [];
    }

}
