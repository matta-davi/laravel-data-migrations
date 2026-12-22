<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Tests\Fixtures;

use Illuminate\Console\Command;
use Jlorente\DataMigrations\Console\Traits\DataMigrationCommandTrait;

/**
 * OptionProbeCommand class.
 *
 * Test-only command that reports how option() behaves for declared and
 * undeclared options.
 *
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
class OptionProbeCommand extends Command
{

    use DataMigrationCommandTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data-migrations:probe-options {--present=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Probe option() behaviour';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->output->write(json_encode([
            $this->option('present'),
            $this->option('absent'),
            is_array($this->option()),
        ]));

        return 0;
    }

}
