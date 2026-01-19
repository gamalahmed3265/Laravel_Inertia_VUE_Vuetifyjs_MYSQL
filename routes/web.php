<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
    
Route::get('/', function () {
    return Inertia::render('Home');
});
Route::get('/about', function () {
    return Inertia::render('About',[
        "user"=> "Gamal",
    ]);
});

Route::get("/shop", function () {
  $products = [
    [
        'id' => 1,
        'shop_id' => 1,
        'name' => 'iPhone 15 Pro',
        'slug' => 'iphone-15-pro',
        'description' => 'Latest Apple iPhone with A17 chip and Pro camera system.',
        'price' => 58999.99,
        'discount_price' => 54999.99,
        'stock' => 25,
        'sku' => 'APL-IP15P-256',
        'category_id' => 3,
        'status' => 'active',
        'rating' => 4.8,
        'images' => [
            'iphone-15-1.jpg',
            'iphone-15-2.jpg',
        ],
        'created_at' => '2025-01-15 14:20:00',
    ],
    [
        'id' => 2,
        'shop_id' => 1,
        'name' => 'Samsung Galaxy S24 Ultra',
        'slug' => 'samsung-galaxy-s24-ultra',
        'description' => 'Powerful Android flagship with 200MP camera.',
        'price' => 45999.00,
        'discount_price' => null,
        'stock' => 40,
        'sku' => 'SMS-S24U-512',
        'category_id' => 3,
        'status' => 'active',
        'rating' => 4.6,
        'images' => [
            's24-1.jpg',
            's24-2.jpg',
        ],
        'created_at' => '2025-01-20 10:00:00',
    ],
    [
        'id' => 3,
        'shop_id' => 2,
        'name' => 'Wireless Headphones',
        'slug' => 'wireless-headphones',
        'description' => 'Noise cancelling wireless headphones.',
        'price' => 2999.99,
        'discount_price' => 2499.99,
        'stock' => 0,
        'sku' => 'AUD-WH-001',
        'category_id' => 5,
        'status' => 'out_of_stock',
        'rating' => 4.3,
        'images' => [
            'headphone-1.jpg',
        ],
        'created_at' => '2024-12-28 18:45:00',
    ],
];

    return Inertia::render("Shop",$products
    );
});Route::get('/contact', function () {
    return Inertia::render('Contact');
});