<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Console\Commands;

use Illuminate\Database\Console\Migrations\InstallCommand as BaseInstallCommand;

/**
 * InstallCommand class.
 * 
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
class InstallCommand extends BaseInstallCommand
{

    /**
     * The name and signature of the console command.
     *
     * Declared as a signature so it takes precedence over the name or
     * signature declared by the parent Laravel command.
     *
     * @var string
     */
    protected $signature = 'migrate-data:install {--database= : The database connection to use}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the data migration repository';

}
