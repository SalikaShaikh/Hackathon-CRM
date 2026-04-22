# 🍕 Restaurant CRM – WooCommerce Integration

A **very basic** Customer Relationship Management system built for a restaurant that uses WooCommerce.  
Displays customers, their recent orders, and allows staff to add communication notes (calls, emails, preferences).

## Features
- Fetches customers & orders live from WooCommerce REST API
- Shows each customer's last 5 orders
- Add text notes per customer (stored in a JSON file)
- Simple, responsive UI

## Tech Stack
- PHP (cURL for API calls)
- HTML / CSS (grid layout)
- JavaScript (form validation)
- JSON file storage (no database needed)

## Setup

1. Clone this repository.
2. Edit `woo_functions.php` – add your WooCommerce store URL, Consumer Key, and Consumer Secret.
3. Run with PHP built-in server:
   ```bash
   php -S localhost:8000