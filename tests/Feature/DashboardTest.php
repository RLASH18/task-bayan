<?php

use App\Models\User;

test('guests are redirected from dashboards to the login page', function () {
    $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
    $this->get(route('freelancer.dashboard'))->assertRedirect(route('login'));
});

test('customers can visit their dashboard but not the freelancer dashboard', function () {
    $user = User::factory()->customer()->create();
    $this->actingAs($user);

    $this->get(route('customer.dashboard'))->assertOk();
    $this->get(route('freelancer.dashboard'))->assertForbidden();
});

test('freelancers can visit their dashboard but not the customer dashboard', function () {
    $user = User::factory()->freelancer()->create();
    $this->actingAs($user);

    $this->get(route('freelancer.dashboard'))->assertOk();
    $this->get(route('customer.dashboard'))->assertForbidden();
});
