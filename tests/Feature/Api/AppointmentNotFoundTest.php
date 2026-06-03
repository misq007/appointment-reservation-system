<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a missing appointment returns a generic 404 without leaking the model class', function () {
    $response = $this->getJson(route('api.v1.appointments.show', ['appointment' => 999999]));

    $response->assertNotFound()
        ->assertExactJson(['message' => 'Resource not found.']);

    expect($response->getContent())
        ->not->toContain('App\\Models')
        ->not->toContain('No query results');
});

test('an unknown api route returns the same generic 404', function () {
    $response = $this->getJson('/api/v1/does-not-exist');

    $response->assertNotFound()
        ->assertExactJson(['message' => 'Resource not found.']);
});
