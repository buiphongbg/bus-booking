## Config Requirement:
- PHP 7.4 - 8.0
- DB schema: https://dbdiagram.io/d/625626c32514c979031d75bd

## Install instructions

Follow by step below:

- #composer install
- #cp .env.example .env
- edit db config on .env
- #php artisan key:generate
- #npm install && npm run dev
- #php artisan migrate:refresh --seed
- #php artisan db:seed --class=RolesAndPermissionsSeeder

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
