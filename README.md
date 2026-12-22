Data Migrations for Laravel
===========================
This extension allows you to separate data migrations from structure migrations.

## Installation

The preferred way to install this extension is through [composer](http://getcomposer.org/download/).

With Composer installed, you can then install the extension using the following commands:

```bash
composer require friendsofcat/laravel-data-migrations
```

or add 

```json
...
    "require": {
        "friendsofcat/laravel-data-migrations": "*"
    }
```

to the ```require``` section of your `composer.json` file.

## Compatibility

| Laravel | PHP |
|---------|-----|
| 10.x | 8.1+ |
| 11.x | 8.2+ |
| 12.x | 8.2+ |
| 13.x | 8.3+ |

Every Laravel 10.x release carries security advisories, so testing this package against Laravel 10 locally
needs `composer update --no-security-blocking`.

## Configuration

1. The ServiceProvider is registered by package auto-discovery on every supported Laravel version. Register it manually
in your config/app.php service provider list only if your application disabled package discovery.

config/app.php
```php
return [
    //other stuff
    'providers' => [
        //other stuff
        \Jlorente\DataMigrations\DataMigrationsServiceProvider::class,
    ];
];
```

2. Publish the new assets.
```shell
php artisan vendor:publish --tag=data-migrations
```
This will create the default migrations directory and the config/data-migrations.php file.

## Usage

By default, the table used to store the data migrations is "migrations_data" table. You 
can change the table on the config/data-migrations.php file.

The data migrations will be stored in the migrations_data folder of the database path if no 
path is specified in the command execution.

The available commands of the package are:

*Create migration command*
```shell
php artisan make:data-migration [name] [--path=]
```
The firts time you use it the data migrations table will be created.

*Run migration command*
```shell
php artisan migrate-data [--path=]
```

*Install command*
```shell
php artisan migrate-data:install [--database=]
```
Creates the data migrations table. It runs automatically the first time `migrate-data` is used.

*Rollback migration command*
```shell
php artisan migrate-data:rollback [--path=]
```

The behavior of the migrations is the same as the regular migrations.

## Testing

```shell
composer install
composer test
```

## License 
Copyright &copy; 2018 José Lorente Martín <jose.lorente.martin@gmail.com>.

Licensed under the MIT license. See LICENSE.txt for details.
