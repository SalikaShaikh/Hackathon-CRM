<?php
// api.php - Returns dummy customer data (no WooCommerce required)

header('Content-Type: application/json');

// Dummy customer data
$dummyCustomers = [
    [
        'id' => 1,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@example.com',
        'total_spent' => 349.99,
        'order_count' => 5
    ],
    [
        'id' => 2,
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane.smith@example.com',
        'total_spent' => 128.50,
        'order_count' => 2
    ],
    [
        'id' => 3,
        'first_name' => 'Michael',
        'last_name' => 'Johnson',
        'email' => 'michael.j@example.com',
        'total_spent' => 567.30,
        'order_count' => 8
    ],
    [
        'id' => 4,
        'first_name' => 'Emily',
        'last_name' => 'Brown',
        'email' => 'emily.brown@example.com',
        'total_spent' => 45.99,
        'order_count' => 1
    ],
    [
        'id' => 5,
        'first_name' => 'David',
        'last_name' => 'Wilson',
        'email' => 'david.wilson@example.com',
        'total_spent' => 0,
        'order_count' => 0
    ],
    [
        'id' => 6,
        'first_name' => 'Sarah',
        'last_name' => 'Martinez',
        'email' => 'sarah.m@example.com',
        'total_spent' => 234.75,
        'order_count' => 3
    ],
    [
        'id' => 7,
        'first_name' => 'Chris',
        'last_name' => 'Taylor',
        'email' => 'chris.taylor@example.com',
        'total_spent' => 89.99,
        'order_count' => 1
    ],
    [
        'id' => 8,
        'first_name' => 'Jessica',
        'last_name' => 'Anderson',
        'email' => 'jessica.anderson@example.com',
        'total_spent' => 450.00,
        'order_count' => 4
    ]
];

// Calculate summary statistics
$totalCustomers = count($dummyCustomers);
$activeCustomers = 0;
$totalOrders = 0;

foreach ($dummyCustomers as $customer) {
    if ($customer['order_count'] > 0) {
        $activeCustomers++;
        $totalOrders += $customer['order_count'];
    }
}

// Prepare response
$response = [
    'success' => true,
    'summary' => [
        'total_customers' => $totalCustomers,
        'active_customers' => $activeCustomers,
        'total_orders' => $totalOrders
    ],
    'customers' => $dummyCustomers,
    'last_updated' => date('Y-m-d H:i:s')
];

echo json_encode($response);
?>