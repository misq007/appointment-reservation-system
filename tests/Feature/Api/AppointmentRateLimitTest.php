<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('api responses expose rate limit headers', function () {
    $response = $this->getJson(route('api.v1.appointments.index'));

    $response->assertOk()
        ->assertHeader('X-RateLimit-Limit', 60);
});

test('read endpoints are throttled at the api limit', function () {
    foreach (range(1, 60) as $i) {
        $this->getJson(route('api.v1.appointments.index'))->assertOk();
    }

    $this->getJson(route('api.v1.appointments.index'))
        ->assertStatus(429);
});

test('write endpoints are throttled at the stricter api-write limit', function () {
    // Invalid payloads still pass through the throttle middleware before validation,
    // so the limiter increments on each attempt and we avoid creating real data.
    foreach (range(1, 20) as $i) {
        $this->postJson(route('api.v1.appointments.store'), [])
            ->assertStatus(422);
    }

    $this->postJson(route('api.v1.appointments.store'), [])
        ->assertStatus(429);
});
