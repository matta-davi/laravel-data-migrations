<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Tests\Unit;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Jlorente\DataMigrations\Tests\Fixtures\OptionProbeCommand;
use Jlorente\DataMigrations\Tests\TestCase;

/**
 * DataMigrationCommandTraitTest class.
 *
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
class DataMigrationCommandTraitTest extends TestCase
{

    public function test_undeclared_options_return_null_and_declared_ones_pass_through()
    {
        $this->app->make(Kernel::class)->registerCommand(new OptionProbeCommand());

        $this->assertSame(0, Artisan::call('data-migrations:probe-options', ['--present' => 'yes']));
        $this->assertSame(['yes', null, true], json_decode(Artisan::output(), true));
    }

}
