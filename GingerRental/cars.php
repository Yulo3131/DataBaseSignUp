<?php


$cars = [
    [
        'id' => 1,
        'name' => 'Toyota Vios',
        'type' => 'sedan',
        'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80',
        'badge' => 'Popular',
        'specs' => ['🚗 Sedan', '⛽ Auto', '5-Seater'],
        'price' => 2000,
        'description' => 'Compact and fuel-efficient sedan perfect for daily commutes.'
    ],
    [
        'id' => 2,
        'name' => 'Honda CR-V',
        'type' => 'suv',
        'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQO0dihe7ECS7hF2r7z8Z6oE1umCbxWJWCtQQ&s',
        'badge' => 'Family',
        'specs' => ['🚙 SUV', '⛽ Auto', '7-Seater'],
        'price' => 3500,
        'description' => 'Spacious family SUV with comfortable seating for everyone.'
    ],
    [
        'id' => 3,
        'name' => 'BMW 3 Series',
        'type' => 'luxury',
        'image' => 'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=800&q=80',
        'badge' => 'Luxury',
        'specs' => ['💎 Luxury', '🏎️ Manual', '5-Seater'],
        'price' => 6000,
        'description' => 'Premium luxury sedan with superior performance and comfort.'
    ],
    [
        'id' => 4,
        'name' => 'Toyota Hiace',
        'type' => 'van',
        'image' => 'https://imgcdnused.carbay.com/PH/car_image/52025/1749883721967.jpeg',
        'badge' => 'Spacious',
        'specs' => ['🚐 Van', '⛽ Auto', '12-Seater'],
        'price' => 4500,
        'description' => 'Spacious van ideal for group travel and events.'
    ],
    [
        'id' => 5,
        'name' => 'Tesla Model X',
        'type' => 'luxury',
        'image' => 'https://media.ed.edmunds-media.com/tesla/model-x/2026/oem/2026_tesla_model-x_4dr-suv_plaid_fq_oem_1_1600.jpg',
        'badge' => 'Eco',
        'specs' => ['⚡ Electric', '🤖 Auto', '7-Seater'],
        'price' => 7500,
        'description' => 'Eco-friendly electric SUV with advanced autonomous features.'
    ],
    [
        'id' => 6,
        'name' => 'Hyundai Elantra',
        'type' => 'sedan',
        'image' => 'https://images.unsplash.com/photo-1542282088-fe8426682b8f?auto=format&fit=crop&w=800&q=80',
        'badge' => 'Budget',
        'specs' => ['🚗 Sedan', '⛽ Auto', '5-Seater'],
        'price' => 2800,
        'description' => 'Affordable sedan with modern design and fuel efficiency.'
    ]
];

/**
 * Get all cars
 */
function getAllCars() {
    global $cars;
    return $cars;
}

/**
 * Get car by ID
 */
function getCarById($id) {
    global $cars;
    foreach ($cars as $car) {
        if ($car['id'] == $id) {
            return $car;
        }
    }
    return null;
}

/**
 * Get cars by type
 */
function getCarsByType($type) {
    global $cars;
    if ($type === 'all') {
        return $cars;
    }
    return array_filter($cars, function($car) use ($type) {
        return $car['type'] === $type;
    });
}

/**
 * Format price as currency
 */
function formatPrice($price) {
    return '₱' . number_format($price, 0);
}

/**
 * Escape HTML entities
 */
function escapeHtml($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>