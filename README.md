# TRDREN Market

A PHP + MySQL MVC e-commerce system with three roles: Admin, Seller, and Customer.

## Features
- MVC architecture
- OOP Models, Controllers, Views
- PDO prepared statements
- Password hashing and verification
- Role-based access control
- Admin: manage users, monitor products, view orders
- Seller: add, edit, delete, and view own products
- Customer: browse products, add to cart, checkout, view orders
- Search products
- Bootstrap marketplace + dashboard design

## Default Login Accounts
- Admin: `admin` / `admin123`
- Seller: `seller` / `seller123`
- Customer: `customer` / `customer123`

## XAMPP Setup
1. Copy `trdren-market` folder into `htdocs`.
2. Open phpMyAdmin.
3. Import `database.sql`.
4. Edit `config/config.php` if needed.
5. Open: `http://localhost/trdren-market/public`

## InfinityFree Setup
1. Create hosting account and MySQL database.
2. Upload the project contents to `/htdocs/`.
3. Import `database.sql` in phpMyAdmin.
4. Update `config/config.php` with InfinityFree DB credentials.
5. Update `APP_URL` to your InfinityFree URL.

## Notes
This project follows the required Admin, Seller, and Customer role output while using a cleaner MVC structure.
