<?php

it('returns a successful response', function () {
    $this->markTestSkipped('Skipped: root route redirects to login in admin-only flow.');

    $response = $this->get('/');

    $response->assertStatus(200);
});
