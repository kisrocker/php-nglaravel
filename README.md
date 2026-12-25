# NgLaravel

Serves an Angular app from Laravel. Laravel does the API, Angular does the rest, and both live on the same domain.

Works with Laravel 10 to 13 and Angular 17+.

## Install

Add the repository to your `composer.json`:

```json
"repositories": [
    { "type": "vcs", "url": "https://git.rocker.services/rocker/php-nglaravel.git" }
]
```

```sh
composer require rocker/nglaravel:dev-master
```

## Set up Angular

Put your Angular project wherever you like, I use `resources/angular`. Then point the build at Laravel's public folder in `angular.json`:

```json
"options": {
  "outputPath": {
    "base": "../../public/assets/angular",
    "browser": ""
  }
},
"configurations": {
  "production": {
    "statsJson": true
  }
}
```

Don't skip `statsJson`, that's where the hashed file names come from.

Delete the default `/` route from `routes/web.php`, run `ng build`, and open your site. While developing, use `ng build --configuration development --watch`.

## Routing

Your Laravel routes always win. Any other GET request gets the Angular app, except for `/api`, which returns a normal 404.

## Config

```sh
php artisan vendor:publish --provider="rocker\NgLaravel\NgBuildServiceProvider"
```

This gives you `config/angular.php` and the Blade view that loads the app.

| Option | Default | |
| --- | --- | --- |
| `output` | `assets/angular` | Build folder inside `public` |
| `except_routes` | `['api']` | URL prefixes Angular should never handle |
| `middleware` | `['web']` | Middleware for the Angular route |
| `cache_store` | `file` | Where the file names are cached, `null` to turn it off |

## Before you go live

The stats file ends up in your public folder and lists your source files. Block it in nginx:

```nginx
location ~ /(browser-|server-)?stats\.json$ {
    deny all;
}
```