<?php

use App\Models\User;

test('guests are redirected from dashboards to the login page', function () {
    $this->get(route('client.dashboard'))->assertRedirect(route('login'));
    $this->get(route('freelancer.dashboard'))->assertRedirect(route('login'));
});

test('clients can visit their dashboard but not the freelancer dashboard', function () {
    $user = User::factory()->client()->create();
    $this->actingAs($user);

    $this->get(route('client.dashboard'))->assertOk();
    $this->get(route('freelancer.dashboard'))->assertForbidden();
});

test('freelancers can visit their dashboard but not the client dashboard', function () {
    $user = User::factory()->freelancer()->create();
    $this->actingAs($user);

    $this->get(route('freelancer.dashboard'))->assertOk();
    $this->get(route('client.dashboard'))->assertForbidden();
});
