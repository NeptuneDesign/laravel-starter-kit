<?php

use Livewire\Livewire;

test("S'affiche avec succès", function () {
    Livewire::test('pages::home')->assertStatus(200);
});
