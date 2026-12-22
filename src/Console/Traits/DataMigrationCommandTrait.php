<?php

/**
 * @author      José Lorente <jose.lorente.martin@gmail.com>
 * @license     The MIT License (MIT)
 * @copyright   José Lorente
 * @version     1.0
 */

namespace Jlorente\DataMigrations\Console\Traits;

/**
 * DataMigrationCommandTrait trait.
 * 
 * @author José Lorente <jose.lorente.martin@gmail.com>
 */
trait DataMigrationCommandTrait
{

    /**
     * Get the value of a command option.
     *
     * The parent Laravel migration commands may read options that the
     * signatures of the package commands do not declare (for example
     * "schema-only" on Laravel 13). Instead of throwing, an undeclared option
     * resolves to null.
     *
     * @param  string|null $key
     * @return mixed
     */
    public function option($key = null)
    {
        if ($key !== null && !$this->input->hasOption($key)) {
            return null;
        }

        return parent::option($key);
    }

    /**
     * Get the path to the migration directory.
     *
     * @return string
     */
    protected function getMigrationPath()
    {
        if (is_string($targetPath = $this->input->getOption('path'))) {
            return $this->laravel->basePath() . '/' . $targetPath;
        } else {
            return $this->laravel->databasePath() . DIRECTORY_SEPARATOR . 'migrations_data';
        }
    }

}
