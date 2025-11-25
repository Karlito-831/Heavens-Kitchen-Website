Heaven’s Kitchen – User Manual
1. Introduction 
 Heaven’s Kitchen is an online restaurant ordering and management platform that allows customers
 to browse menus, place orders, and book reservations online. The system includes an admin panel
 for managing customers, menu items, orders, reservations, and performance analytics.
 2. System Overview
 The system is built using PHP, MySQL, HTML, CSS, and JavaScript, and can be hosted on a web
 server (e.g., cPanel or XAMPP). It includes both a customer interface and an admin interface.
 3. Customer Features
 • **Home Page (index.php):** Displays restaurant highlights and navigation links. • **Menu Page
 (menu.php):** Lists available food and drinks with descriptions and prices. • **Checkout
 (checkout.php):** Allows customers to confirm and pay for their orders. • **Order Tracking
 (order_status.php):** View live order status and delivery progress. • **Account Access (login.php /
 forgot_password.php):** Enables login, logout, and password recovery. • **Reservations
 (admin_reservations.php):** Customers can reserve tables online. • **Loyalty and Offers
 (loyalty.php):** Displays ongoing rewards and offers.
 4. Admin Features
 • **Admin Dashboard:** Central hub for restaurant management. • **Customer Management
 (admin_customers.php):** View and manage registered users. • **Menu Management
 (admin_menu.php):** Add, edit, or remove food and drink items. • **Order Management
 (admin_orders.php):** Monitor and update customer orders. • **Reservations
 (admin_reservations.php):** Manage table bookings. • **Analytics (admin_stats.php):** Displays
 sales, order, and customer statistics.
 5. Installation Guide
 1. **Database Setup:** - Import the SQL file `heavens_kitchen_db.sql` into your MySQL server
 using phpMyAdmin. 2. **Configuration:** - Open `config.php` and set your database credentials
 (host, username, password, database name). 3. **Hosting:** - Upload all project files to your web
 host (or run via localhost using XAMPP). - Ensure `.htaccess` is properly configured for routing. 4.
 **Accessing the System:** - Navigate to the website URL or
 `http://localhost/heavens-kitchen-live-main/` - Admins can log in via `login.php` using their
 credentials.
 6. Email Notifications
 The system includes `email_sender.php` and `email_template.php` for sending automatic email
 confirmations for orders and reservations. Admins can configure the SMTP details within these files
 for production use.
 7. Database Structure
 The MySQL database contains key tables for users, menu items, orders, reservations, and loyalty
 records. The `heavens_kitchen_db.sql` file defines the full schema and includes sample data for
 testing.
8. Troubleshooting
 • **Database Connection Error:** Check `db_connect.php` credentials. • **Blank Page:** Ensure
 PHP errors are enabled or check error logs. • **Email Not Sending:** Update SMTP settings in
 `email_sender.php`. • **Images Not Displaying:** Verify file paths and permissions.
 9. Credits
 Developed by: Heaven’s Kitchen Development Team Team Members: Karl Edoun, Elgin Botterill,
 Kyle Darwin, Kai Jugdharree, and Rudasen Pather.
