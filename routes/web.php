<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

Route::get('/', function () {
    $pages = collect(File::files(resource_path('views/pages')))
        ->filter(fn ($file) => $file->getExtension() === 'php')
        ->map(function ($file) {
            $slug = str_replace('.blade.php', '', $file->getFilename());

            return [
                'slug' => $slug,
                'title' => str($slug)->replace('-', ' ')->title()->toString(),
                'url' => route('pages.show', $slug),
            ];
        })
        ->sortBy('title')
        ->values();

    return view('home', ['pages' => $pages]);
})->name('home');

Route::get('/{slug}', function (string $slug) {
    $view = 'pages.'.$slug;

    abort_unless(View::exists($view), 404);

    return view($view);
})->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('pages.show');
