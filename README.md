# CtrlA 

CtrlA is a custom mechanical keyboard store as part of a project in CMSC 127, incorporating databases. This is an online shop 
where customers can create an account, log in, manage their profile, browse a keyboard collection as well as order it, and 
manage their delivery addresses. A separate admin account is directed to a merchant dashboard, where they will be able to see 
and manage the products catalogue, their availability and inventory, and the orders and sales made. The store has six keyboard sizes
(60% Ace, 65% Jack, 75% Knave, 80% Joker, 96% Queen, and 100% King), and the database is designed to record which cases, keycaps,
and switches the user added to their cart. Once a customer places their order, it will automatically reflect in the user profile. Admins also have the privilege of adding to cart and ordering products.

## Description of the data and file structure
The project has two parts: the files that makes up the website, and the MySQL database that stores the users data. This site is written 
in PHP, HTML, CSS, and JavaScript, and uses MySQL (MariaDB) for storing data. 

### Website Files
- index.php: the home page. This holds the navigation bar where the log in form pop-up, the keyboard collection, and about page can be accessed.
- CtrlA-about.php: the about page, where it also has the navigation bar.
- CtrlA-100king.php, CtrlA-96queen.php, CtrlA-80joker.php, CtrlA-75knave.php, CtrlA-65jack.php, CtrlA-60ace.php: the products page, their prices, and also has the navigation bar. Products can be added to cart.
- conn.php: the database connection, meant to not be shared publicly. 
- sign-up.php: the sign-up form for new customers.
- signup.php: handles the data it receives from the sign-up form and login form. It creates new account and checks log-in details if they match the current records in the database
- user_profile.php: the logged-in user's page where their Profile, Orders, and Address can be read only.
- merchant-dashboard.php: the admin's page. Note: only accounts that are marked as admin has access to this page.
- logout.php: ends the session after a period or time or after logged out by the user manually.
- session.php: shared session settings of every page in the website that needs to know the user who is logged in.
- cart.php: displays products added to cart by the user taken from the cart_items table in the database. This page is also where users can choose their payment method and access the page to edit their contact and address details  
- add_to_cart.php: handles the data from the products page and sends it to the cart_items table in the database.
- edit_details.php: accessed from cart.php. This page allows users to add address details and stores it in the database.
- place_order.php: handles the data from the cart page and places the finalized orders along with their payment and address details in the appropriate tables in the database.
- The site also utilizes multiple JS and CSS files to facilitate user interaction and website design.

### MySQL database
The database is called if0_43610801_ctrl_a on the local setup (XAMPP). Its tables relate to each other as follows:
- user_account: one row per user/admin. Attributes include the user_id, f_name, l_name, email (unique), phone, password_hash, create_date, and admin.
- cases, keycaps and switch_type: the products that can be chosen. Attributes include their id, price, and stocks.
- cart_items: contains product variations added to cart by the respective users along with its quantity and price. Attributes include their id, user_id, case_id, keycaps_id, switch_type, quantity, order_date, total_amount, and order_is_placed (bool). 
- orders: links a user to a cart item that has been ordered. Attributes include the order, cart_item, and user id.
- pays: stores the payment method used by a user for a specific order. Attributes include the user_id, order_id, method, amount, status, reference number, and date of payment.
- address: delivery addresses, linked to user_account by user_id. Columns include recipient_name, phone, street, barangay, city, province, postal_code, is_contact (bool), and is_default (bool).
- delivers: accepts data about the delivery of each order. Attributes include delivery, address, and cart item id, courier, tracking_number, delivery status, shipment_date, and delivery_date. Implementation of this table on the site is to follow.
- reviews: accepts reviews made by the users regarding the quality of their products received. Attributes include review_id, user_id, cart_item_id, rating, feedback, updated_at (date). Implementation of this table on the site is to follow.

### Codes and conventions
- The admin column in user_account is 1 for the admin and 0 for a normal user.
- Every id column that identifies a row (example: user_id, order_id) auto-incremmnent.
- Passwords are stored as hash, which looks like a long string starting with $2y$.

## Access Information
- Local copy: XAMPP through localhost
- Online copy: InfinityFree (proper deployment to follow) via https://cmsc-127-ctrl-a.xo.je/index.php

### Backup and Recovery
- backup.php: this is set to download the current data in the local database onto the local computer. Note: for online copy, it needs to be sqlXXX.infinityfree.com as host and the if0_... user and password.

