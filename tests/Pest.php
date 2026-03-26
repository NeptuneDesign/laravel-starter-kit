<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

pest()
    ->extends(TestCase::class)
    ->use(LazilyRefreshDatabase::class)
    ->beforeEach(function () {
        Http::preventStrayRequests();
    })
    ->in('../resources/views', 'Feature', 'Unit');
