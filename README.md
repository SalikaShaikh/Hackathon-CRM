# 🍽️ Restaurant CRM Dashboard

A lightweight Customer Relationship Management (CRM) dashboard built for a hackathon.  
Displays customer information, order statistics, and a clean UI – ready to be connected to a live WooCommerce store.

## ✨ Features

- 📊 **Summary Cards** – Total customers, active customers, total orders  
- 👥 **Customer Table** – List of customers with name, email, order count, total spent, and status (Active/Inactive)  
- 🔄 **Refresh Button** – Manually reload data from the backend  
- 📱 **Responsive Design** – Works on desktop, tablet, and mobile  
- 🧪 **Dummy Data** – No external API or WooCommerce setup required (runs locally)

## 🛠️ Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript (ES6)  
- **Backend:** PHP (returns dummy JSON data)  
- **Server:** Any local PHP server (XAMPP / WAMP / MAMP)


## Setup

1. Clone this repository.
2. Edit `woo_functions.php` – add your WooCommerce store URL, Consumer Key, and Consumer Secret.
3. Run with PHP built-in server:
   ```bash
   php -S localhost:8000
