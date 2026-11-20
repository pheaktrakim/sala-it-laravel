<?php

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('items can be retrieved through the route', function () {
    Item::factory()->create([
        'name' => 'Sample Gadget',
        'description' => 'A test gadget in SQLite',
    ]);

    $response = $this->get(route('items.index'));

    $response->assertOk()
        ->assertJsonFragment([
            'name' => 'Sample Gadget',
            'description' => 'A test gadget in SQLite',
        ]);
});
