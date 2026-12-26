<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the shop page renders successfully', function () {
    $response = $this->get('/shop');

    $response->assertOk();
    $response->assertSee('Find your perfect pair');
});
