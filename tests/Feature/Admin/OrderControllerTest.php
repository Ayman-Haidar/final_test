<?php

test('the admin order page renders when an ordered product was deleted', function () {
    $product = createProduct();
    $order = createOrderFor(createCustomer(), $product);
    $product->delete();

    $this->actingAs(createAdmin(), 'admin')
        ->get("/admins/orders/{$order->id}")
        ->assertOk()
        ->assertSee('Test Product');
});
