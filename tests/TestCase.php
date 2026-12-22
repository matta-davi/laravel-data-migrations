<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Tests;

use Jlorente\DataMigrations\DataMigrationsServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

/**
 * TestCase class.
 *
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
abstract class TestCase extends BaseTestCase
{

    /**
     * Get the package providers.
     *
     * @param  \Illuminate\Foundation\Application $app
     * @return array
     */
    protected function getPackageProviders($app)
    {
        return [DataMigrationsServiceProvider::class];
    }

    /**
     * Define the environment setup.
     *
     * @param  \Illuminate\Foundation\Application $app
     * @return void
     */
    protected function defineEnvironment($app)
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('data-migrations.table', 'migrations_data');
    }

}
