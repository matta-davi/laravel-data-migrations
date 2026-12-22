<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Jlorente\DataMigrations\Console\Commands\InstallCommand;
use Jlorente\DataMigrations\Console\Commands\MakeMigrateDataCommand;
use Jlorente\DataMigrations\Console\Commands\MigrateDataCommand;
use Jlorente\DataMigrations\Console\Commands\RollbackDataCommand;
use Jlorente\DataMigrations\Tests\TestCase;

/**
 * CommandRegistrationTest class.
 *
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
class CommandRegistrationTest extends TestCase
{

    /**
     * Package command names resolve to the package classes.
     */
    public function test_package_commands_are_registered_under_their_names()
    {
        $expected = [
            'migrate-data' => MigrateDataCommand::class,
            'migrate-data:install' => InstallCommand::class,
            'migrate-data:rollback' => RollbackDataCommand::class,
            'make:data-migration' => MakeMigrateDataCommand::class,
        ];

        $all = Artisan::all();
        foreach ($expected as $name => $class) {
            $this->assertArrayHasKey($name, $all, "Command $name is not registered");
            $this->assertInstanceOf($class, $all[$name], "Command $name resolves to the wrong class");
        }
    }

    /**
     * Laravel commands are not shadowed by package commands.
     */
    public function test_laravel_commands_are_not_shadowed()
    {
        $all = Artisan::all();
        foreach (['migrate', 'migrate:install', 'migrate:rollback', 'make:migration'] as $name) {
            $this->assertArrayHasKey($name, $all);
            $this->assertStringStartsWith('Illuminate\\Database\\Console\\Migrations\\', get_class($all[$name]), "Command $name is shadowed");
            $this->assertStringStartsNotWith('Jlorente\\DataMigrations\\', get_class($all[$name]), "Command $name is shadowed");
        }
    }

}
