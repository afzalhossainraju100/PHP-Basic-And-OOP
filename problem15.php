<?php
$shoppingCart = [
    [
        'name' => 'Laptop',
        'price' => 999.99,
        'quantity' => 1
    ],
    [
        'name' => 'Smartphone',
        'price' => 499.99,
        'quantity' => 2
    ],
    [
        'name' => 'Tablet',
        'price' => 299.99,
        'quantity' => 3
    ]
];
$totalCost = 0;
foreach ($shoppingCart as $item) {
    $totalCost += $item['price'] * $item['quantity'];
}
echo "Total cost: $" . number_format($totalCost, 2);
?>