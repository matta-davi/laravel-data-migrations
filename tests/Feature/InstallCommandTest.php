<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Jlorente\DataMigrations\Tests\TestCase;

/**
 * InstallCommandTest class.
 *
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
class InstallCommandTest extends TestCase
{

    public function test_install_creates_the_data_migrations_table()
    {
        $this->assertFalse(Schema::hasTable('migrations_data'));
        $this->assertSame(0, Artisan::call('migrate-data:install'));
        $this->assertTrue(Schema::hasTable('migrations_data'));
    }

    public function test_install_accepts_the_database_option()
    {
        $this->assertSame(0, Artisan::call('migrate-data:install', ['--database' => 'testing']));
        $this->assertTrue(Schema::hasTable('migrations_data'));
    }

}
