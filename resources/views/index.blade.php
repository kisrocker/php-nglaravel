@php
    $ngPath = trim(config('angular.output'), '/');

    if (!empty($ngAssets)) {
        // production build: the hashed file names, read from Angulars stats file
        $ngStyles = array_filter([$ngAssets['styles'] ?? null]);
        $ngScripts = array_filter([$ngAssets['polyfills'] ?? null, $ngAssets['main']]);
    } else {
        // development build: only include what the used Angular builder has emitted
        $ngExists = fn ($file) => is_file(public_path("$ngPath/$file"));
        $ngStyles = array_filter(['styles.css'], $ngExists);
        $ngScripts = array_filter(['runtime.js', 'polyfills.js', 'vendor.js', 'main.js'], $ngExists);
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="favicon.ico" />
    <meta name="theme-color" content="#000000" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <base href="/" />

    @foreach ($ngStyles as $ngFile)
        <link rel="stylesheet" href="/{{ $ngPath }}/{{ $ngFile }}">
    @endforeach
  </head>
  <body>
    <noscript>You need to enable JavaScript to run this app.</noscript>

    <app-root></app-root>

    {{-- Angular emits ES modules, which are deferred by default --}}
    @foreach ($ngScripts as $ngFile)
        <script src="/{{ $ngPath }}/{{ $ngFile }}" type="module"></script>
    @endforeach
  </body>
</html>
