<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Jlorente\DataMigrations\Tests\TestCase;

/**
 * MigrateDataCommandTest class.
 *
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
class MigrateDataCommandTest extends TestCase
{

    public function test_migrate_and_rollback_on_a_fresh_database()
    {
        $options = [
            '--path' => [dirname(__DIR__) . '/Fixtures/migrations_data'],
            '--realpath' => true,
            '--force' => true,
        ];

        $this->assertSame(0, Artisan::call('migrate-data', $options));

        $this->assertTrue(Schema::hasTable('migrations_data'));
        $rows = DB::table('migrations_data')->pluck('migration')->all();
        $this->assertSame(['2024_01_01_000000_create_data_fixture_table'], $rows);
        $this->assertTrue(Schema::hasTable('data_fixture'));
        $this->assertSame(1, DB::table('data_fixture')->count());

        $this->assertSame(0, Artisan::call('migrate-data:rollback', $options));

        $this->assertFalse(Schema::hasTable('data_fixture'));
        $this->assertSame(0, DB::table('migrations_data')->count());
    }

}
