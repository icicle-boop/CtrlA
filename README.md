# CtrlA 

CtrlA is a custom mechanical keyboard store as part of a project in CMSC 127, incorporating databases. This is an online shop 
where customers can create an account, log in, manage their profile, browse a keyboard collection as well as order it, and 
manage their delivery addresses. A separate admin account is directed to a merchant dashboard, where they will be able to see 
and manage the products catalogue, their availability and inventory, and the orders and sales made. The store has six keyboard sizes
(60% Ace, 65% Jack, 75% Knave, 80% Joker, 96% Queen, and 100% King), and the database is designed to record which cases, keycaps,
and switches the user added to their cart. Once a customer places their order, it will automatically reflect in the user profile.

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
- logout.php: ends the session.
- session.php: shared session settings of every page in the website that needs to know the user who is logged in.
- cart.html:??
- cart.php: ??
- edit_details.php: ??
- place_order.php: ??
- JS and CSS

### MySQL database
The database is called if0_43610801_ctrl_a on the local setup (XAMPP). Its tables relate to each other as follows:
- user_account: one row per user/admin. Columns include the user_id, f_name, l_name, email (unique), phone, password_hash, create_date, and admin.
- cases, keycaps and switch_type: the products that can be chosen. Columns include their id, price, and stocks.
- contains:??
- cart_items: ??
- orders: links a user to a cart item that has been ordered.
- pays: ?? 
- address: delivery addresses, linked to user_account by user_id. Column include recipient_name, phone, street, barangay, city, province, postal_code, is_contact, and is_default.
- delivers: ??
- reviews: ??

### Codes and conventions
- The admin column in user_account is 1 for the admin and 0 for a normal user.
- Every id column that identifies a row (example: user_id, order_id) auto-incremmnent.
- Passwords are stored as hash, which looks like a long string starting with 2y.

## Access Information
- Local copy: XAMPP
- Online copy: InfinityFree


