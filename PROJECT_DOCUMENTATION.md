# CineBooking – Complete & Detailed Project Documentation & Viva Guide

Welcome to the ultimate documentation guide for **CineBooking**, a dynamic Web-based Movie Ticket Booking System built using **PHP, MySQL, Vanilla JavaScript, and CSS**. This documentation is structured to help you understand every aspect of the project, including file structures, data schemas, security measures, and logic flows. If your teacher/instructor ("Sir") asks anything about the code or database, you can confidently explain it using this guide.

---

## Table of Contents
1. [Project Overview & Key Features](#1-project-overview--key-features)
2. [Technology Stack](#2-technology-stack)
3. [Complete Directory & File Walkthrough](#3-complete-directory--file-walkthrough)
4. [Database Architecture & Relationships](#4-database-architecture--relationships)
5. [In-Depth Logic & Code Implementation Details](#5-in-depth-logic--code-implementation-details)
   - [A. Client & Server-Side Input Validation (Login & Sign Up)](#a-client--server-side-input-validation-login-&-sign-up)
   - [B. Database Connection (PDO) & Prepared Statements](#b-database-connection-pdo-&-prepared-statements)
   - [C. Interactive Seat Booking & AJAX Logic](#c-interactive-seat-booking-&-ajax-logic)
   - [D. eSewa Payment Signature Calculation (HMAC-SHA256)](#d-esewa-payment-signature-calculation-hmac-sha256)
   - [E. Database Transaction & Multi-Table Inserts](#e-database-transaction-&-multi-table-inserts)
6. [Step-by-Step User Flow](#6-step-by-step-user-flow)
7. [Comprehensive Viva Questions & Answers](#7-comprehensive-viva-questions-&-answers)

---

## 1. Project Overview & Key Features

**CineBooking** is an online platform that replicates a modern movie theater ticketing system. It allows customers to browse movies, watch trailers, select showtimes, choose specific seats (regular or premium) from a dynamic grid map, book them, and pay using local digital wallets (such as eSewa).

### Core Features:
* **Interactive Cinema Seat Mapper**: Shows currently free/occupied seats dynamically. Premium seats are priced higher than regular seats.
* **Dual Authentication System**: Standard customer registration and login, plus a dedicated security-restricted administrator portal.
* **Nepal eSewa Payment Integration**: Generates signed payment forms containing HMAC-SHA256 hashes to guarantee secure transaction processing.
* **Notification Subscriptions**: Users can opt-in to notifications for "coming soon" movies to receive alerts.
* **Wishlist System**: Adds movies to a personalized wishlist using asynchronous background requests (AJAX/Fetch) without reloading the page.
* **Admin Control Center**: Allows administrators to view dashboard sales metrics, add/edit movies, upload posters, review registered users, and audit individual booking history.

---

## 2. Technology Stack

* **Frontend**: HTML5, Vanilla CSS3 (custom responsive layouts, custom grids, and frosted glass/glassmorphism aesthetics), Vanilla JavaScript (ES6+ for interactive DOM, Fetch API, and input validations).
* **Backend**: PHP (Object-Oriented Database Connection using PDO, session-based state management).
* **Database**: MySQL (Relational architecture, foreign keys, transaction controls, and composite indices).
* **Payment Gateway**: eSewa API (HMAC verification).

---

## 3. Complete Directory & File Walkthrough

### Root Directory:
* **`index.php`**: The entry point of the website. It loads the navigation, features a sliding image banner carousel of featured movies, lists currently showing movies, shows coming soon films, and handles the search filter input.
* **`home.css` & `home.js`**: Styled layout rules and scripts driving the slides, heart icons (wishlist), and background transitions on the home page.
* **`movie.php` & `movie.css`**: Detail page for a selected movie. Shows the synopsis, cast, age rating, duration, and displays showtimes for booking.
* **`wishlist_toggle.php` & `notify_toggle.php`**: Server-side API files. They receive AJAX POST requests containing `movie_id` and toggle the respective entry in the database, returning a JSON response.
* **`about.php` & `contact.php`**: Informational static pages displaying cinema history, map locations, and contact forms.
* **`update_schema.php` & `check_schema.php`**: Utility scripts to easily add or fix columns/tables in the MySQL database during installation.

### `database/` Folder:
* **`database/db.php`**: Establishes the database connection using **PDO**. It configures error handling to throw exceptions (`PDO::ERRMODE_EXCEPTION`) and sets the default fetch mode to associative arrays (`PDO::FETCH_ASSOC`) for clean, secure queries.
* **`database/database.sql`**: Contains the full schema with statements to create tables, construct foreign keys, set constraints, and seed a demo user.

### `includes/` Folder:
* **`includes/movie_functions.php`**: The engine for fetching movie data. Includes methods:
  - `getFallbackMovies()`: Provides static fallback movie arrays. If the database is completely empty (e.g. on new setup), the homepage still loads beautiful dummy movies rather than appearing broken.
  - `getNowShowing()`, `getComingSoon()`, `getPopularMovies()`, `getCarouselMovies()`: Run queries to retrieve movies based on release status, sorting criteria, and featured flags.
  - `isInWishlist()`: Checks if a specific user has liked a movie.

### `login/` & `signup/` Folders:
* **`login/login.php` & `signup/signup.php`**: Interface and PHP logic for logging in and signing up.
* **`login/script.js` & `signup/signup.js`**: Client-side validation scripts.
* **`login/style.css` & `signup/signup.css`**: Styling sheets optimized with custom alert boxes and validation error elements.

### `booking/` Folder:
* **`booking/booking.php`**: Renders the dynamic seat grid (e.g. Row A to H, seats 1 to 10). Integrates JavaScript variables containing already booked seats.
* **`booking/script.js`**: Drives the interactive seat map. Listens for clicks, toggles the "selected" class, updates the count of selected seats, calculates prices (regular vs. premium), and builds form inputs to pass to the backend.
* **`booking/get_booked_seats.php`**: API queried by AJAX. Returns a JSON list of seat IDs already booked for a specific showtime.
* **`booking/prepare_booking.php`**: Runs a database transaction. Inserts a record into the `bookings` table with a `pending` status, links the selected seats in the `booking_seats` table, and prepares form inputs for payment gateways.
* **`booking/process_esewa.php`**: Callback handler that parses payment responses from eSewa, validates signatures, and transitions booking status from `pending` to `confirmed`.
* **`booking/prepare_simulation.php`**: Alternative mock booking script that creates a successful ticket bypass for demo purposes without external wallet accounts.
* **`booking/view_ticket.php`**: Renders a printable movie ticket with show details, user information, and a custom CSS barcode.

### `profile/` Folder:
* **`profile/profile.php`**: User panel. Displays active bookings (with links to print tickets), booking history, wishlist items, and personal details.
* **`profile/profile.css` & `profile/profile.js`**: Styles and animations for user dashboard navigation tabs.
* **`profile/logout.php`**: Destroys the active session and redirects the user to the homepage.

### `admin/` Folder:
* **`admin/dashboard.php`**: Main page for administrator role, displaying stats like total users, total movies, revenue earned, and recently booked tickets.
* **`admin/manage_movies.php` & `admin/movie_form.php`**: Add, update, feature, or delete movie entries (handles file uploads for poster images).
* **`admin/manage_users.php` & `admin/user_details.php`**: View active users, delete spam accounts, and view user booking lists.
* **`admin/admin_auth_check.php`**: Security check included at the top of all admin pages. Redirects users to `admin_login.php` if `$_SESSION['role'] !== 'admin'`.

---

## 4. Database Architecture & Relationships

### Complete Schema Definitions:

1. **`users`**:
   - `user_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `username` (VARCHAR(50), UNIQUE)
   - `name` (VARCHAR(100))
   - `email` (VARCHAR(100), UNIQUE)
   - `password_hash` (VARCHAR(255))
   - `role` (ENUM('customer', 'admin'), DEFAULT 'customer')
   - `created_at` (TIMESTAMP)

2. **`movies`**:
   - `movie_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `title` (VARCHAR(150))
   - `genre` (VARCHAR(50))
   - `duration_minutes` (INT)
   - `description` (TEXT)
   - `poster_image` (VARCHAR(255))
   - `release_year` (YEAR)
   - `age_rating` (VARCHAR(10))

3. **`halls`**:
   - `hall_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `hall_name` (VARCHAR(50))
   - `total_seats` (INT)

4. **`seats`**:
   - `seat_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `hall_id` (INT, FOREIGN KEY referencing `halls(hall_id)`)
   - `seat_row` (VARCHAR(5))
   - `seat_number` (INT)
   - `seat_type` (ENUM('regular', 'premium'))
   - *Constraint*: `UNIQUE KEY unique_seat_per_hall(hall_id, seat_row, seat_number)` to prevent overlapping coordinate seats.

5. **`showtimes`**:
   - `showtime_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `movie_id` (INT, FOREIGN KEY referencing `movies(movie_id)`)
   - `hall_id` (INT, FOREIGN KEY referencing `halls(hall_id)`)
   - `show_date` (DATE)
   - `show_time` (TIME)

6. **`bookings`**:
   - `booking_id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `user_id` (INT, FOREIGN KEY referencing `users(user_id)`)
   - `showtime_id` (INT, FOREIGN KEY referencing `showtimes(showtime_id)`)
   - `barcode_value` (VARCHAR(50), UNIQUE)
   - `total_amount` (DECIMAL(10, 2))
   - `status` (ENUM('confirmed', 'cancelled', 'pending'))
   - `checked_in` (TINYINT)

7. **`booking_seats`**:
   - `booking_id` (INT, FOREIGN KEY referencing `bookings(booking_id)`)
   - `seat_id` (INT, FOREIGN KEY referencing `seats(seat_id)`)
   - *Composite Primary Key*: `PRIMARY KEY (booking_id, seat_id)`

8. **`wishlist`**:
   - `wishlist_id` (INT, PRIMARY KEY)
   - `user_id` (INT, FOREIGN KEY)
   - `movie_id` (INT, FOREIGN KEY)

9. **`notifications`**:
   - `notification_id` (INT, PRIMARY KEY)
   - `user_id` (INT, FOREIGN KEY)
   - `movie_id` (INT, FOREIGN KEY)

---

## 5. In-Depth Logic & Code Implementation Details

### A. Client & Server-Side Input Validation (Login & Sign Up)
We enforce validation at two separate levels:
1. **Client-Side (JavaScript - `signup.js`)**: Runs instantly when the user clicks "Sign Up". It prevents form submission if rules are violated, updating `.error-msg` spans without reloading the page.
   * *Regex Checks*:
     - Full Name check: `/^[a-zA-Z\s'-]+$/` (only letters, spaces, hyphens, and apostrophes).
     - Username check: `/^[a-zA-Z0-9_-]+$/` (alphanumeric, underscores, hyphens) with length $3 \le \text{length} \le 20$.
     - Email check: `/^[^\s@]+@[^\s@]+\.[^\s@]+$/` (standard pattern).
     - Password check: Enforces length $\ge 8$ and checks strength via `/[A-Z]/` (uppercase), `/[a-z]/` (lowercase), `/[0-9]/` (number), and `/[^a-zA-Z0-9]/` (special character).
2. **Server-Side (PHP - `signup.php`)**: Re-evaluates these exact checks using PHP's regex functions (`preg_match()`) and validation filters (`filter_var($email, FILTER_VALIDATE_EMAIL)`). If validation passes, the password is encrypted using Bcrypt before saving:
   ```php
   $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
   ```

### B. Database Connection (PDO) & Prepared Statements
In `database/db.php`, we connect using the PHP Data Objects (PDO) driver, which provides a secure interface:
```php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=movie_ticket_db;charset=utf8mb4", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
```
* **Why `ATTR_EMULATE_PREPARES => false`?** This tells MySQL to perform actual prepared statements rather than emulating them, which increases SQL Injection resistance.

### C. Interactive Seat Booking & AJAX Logic
When the seat grid is loaded, we map seats dynamically:
1. JavaScript makes a call to `get_booked_seats.php?showtime_id=X`.
2. The returned JSON array of seat IDs is parsed, and the script toggles the `.occupied` class on matching seat boxes, making them unclickable:
   ```javascript
   // JS Snippet
   fetch(`get_booked_seats.php?showtime_id=${showtimeId}`)
     .then(res => res.json())
     .then(occupiedSeats => {
         occupiedSeats.forEach(seatId => {
             const seatEl = document.querySelector(`[data-seat-id="${seatId}"]`);
             if (seatEl) {
                 seatEl.classList.add("occupied");
             }
         });
     });
   ```

### D. eSewa Payment Signature Calculation (HMAC-SHA256)
eSewa requires transactions to be signed to prevent tampering (e.g. changing the transaction cost in the HTML form before submitting). 
1. We generate a signature by concatenating payment parameters in a specific string format:
   `"total_amount=X,transaction_uuid=Y,product_code=Z"`
2. We sign this string using the **HMAC-SHA256** hashing algorithm combined with a secret key:
   ```php
   $signature_string = "total_amount=$total_amount,transaction_uuid=$transaction_uuid,product_code=$product_code";
   $signature = base64_encode(hash_hmac('sha256', $signature_string, $secret_key, true));
   ```
3. eSewa verifies the signature on their end. If anyone attempts to change the price in the browser developer tools, the signature check fails, and eSewa rejects the payment.

### E. Database Transaction & Multi-Table Inserts
When saving a booking, we must modify two tables (`bookings` and `booking_seats`). If one succeeds but the other fails, it corrupts our data. To prevent this, we run a **Database Transaction**:
```php
try {
    $pdo->beginTransaction();

    // 1. Insert into bookings table
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, showtime_id, total_amount, status) VALUES (?, ?, ?, 'pending')");
    $stmt->execute([$userId, $showtimeId, $totalAmount]);
    $bookingId = $pdo->lastInsertId();

    // 2. Insert selected seats into booking_seats table
    $stmtSeat = $pdo->prepare("INSERT INTO booking_seats (booking_id, seat_id) VALUES (?, ?)");
    foreach ($selectedSeats as $seatId) {
        $stmtSeat->execute([$bookingId, $seatId]);
    }

    $pdo->commit(); // Save both operations permanently
} catch (Exception $e) {
    $pdo->rollBack(); // Undo everything if any query fails
    echo "Transaction Failed: " . $e->getMessage();
}
```

---

## 6. Step-by-Step User Flow

To demonstrate the application clearly, follow this step-by-step path:
1. **Homepage (`index.php`)**: Browse active movies. Search for a title or filter by genre.
2. **Wishlist & Notifications**: Click the heart icon on any movie. It updates the database via Fetch API and turns red. Subscribe to alerts for upcoming movies.
3. **Movie Detail (`movie.php`)**: Click on a movie card, read details, select a date, and click a showtime.
4. **Login/Register redirect**: If you are not logged in, the system redirects you to `login.php?next=booking/booking.php`. Fill in credentials to log in.
5. **Seat Selection (`booking.php`)**: Click dynamic seats (Premium seats cost more). The total amount displays dynamically. Click "Book Tickets".
6. **Checkout Simulation**: Choose to pay via eSewa or mock checkout.
7. **Ticket View (`view_ticket.php`)**: Once confirmed, a screen appears containing the printable ticket, show details, a barcode, and seat numbers.
8. **Profile Tab (`profile.php`)**: View your profile to see past history and active tickets.
9. **Admin Panel (`admin/dashboard.php`)**: Log in as administrator (`admin` credentials) to view sales graphs, modify movies, upload poster files, and audit user records.

---

## 7. Comprehensive Viva Questions & Answers

#### Q1: "Why did you choose PDO over MySQLi?"
* **Answer**: *"PDO (PHP Data Objects) is database-agnostic. If we decide to migrate our database from MySQL to PostgreSQL or SQLite, we only need to update the connection string in `db.php` without rewriting all our query scripts. Additionally, PDO has excellent prepared statement options and built-in error handling using exceptions."*

#### Q2: "How is session tracking implemented?"
* **Answer**: *"We call `session_start()` at the beginning of each PHP page. Once a user logs in successfully, we store details like `$_SESSION['user_id']`, `$_SESSION['name']`, and `$_SESSION['role']`. On protected pages (like booking checkout or admin panels), we check if these session variables exist. If they do not, we redirect the user to the login screen."*

#### Q3: "What is `password_hash()` and why not use `MD5` or `SHA1`?"
* **Answer**: *"`MD5` and `SHA1` are outdated hashing algorithms that are highly vulnerable to collision attacks and rainbow table lookups. PHP’s `password_hash()` uses the **Bcrypt** algorithm. It is highly secure because it automatically incorporates a unique salt for each password and allows us to scale computing cost parameters to defend against brute force attempts."*

#### Q4: "How does the file upload system for movie posters work?"
* **Answer**: *"Inside `admin/movie_form.php`, the form uses the `enctype="multipart/form-data"` attribute. When submitted, the PHP script extracts details from the `$_FILES['poster']` array. We perform validation checks (verifying the file extension is an image format like jpg/png, and limiting file size), rename the file with a unique name to prevent naming collisions, and save it in the `uploads/` directory using `move_uploaded_file()`."*

#### Q5: "Explain the difference between `JOIN` queries used in your project."
* **Answer**: *We use `JOIN`s to query related data across multiple tables. For instance, to fetch a user's booking details:
  - We join `bookings` with `showtimes` on `showtime_id` to get show dates.
  - We join `showtimes` with `movies` on `movie_id` to retrieve the movie title.
  - We use an `INNER JOIN` because we only want to retrieve bookings that have valid, matching showtimes and movies. If we wanted to list all movies regardless of whether they have showtimes, we would use a `LEFT JOIN`."*

#### Q6: "How does JavaScript update the seat prices dynamically?"
* **Answer**: *"Each seat HTML element contains attributes like `data-seat-id` and `data-seat-type` ('regular' or 'premium'). Our JavaScript file `booking/script.js` listens for click events on the seats grid. When a seat is selected, the script reads its type. If it is premium, it adds the premium charge (e.g. 500) to the total; if it is regular, it adds the regular charge (e.g. 300). It then updates the inner text of the total price element on the page."*

#### Q7: "What is a transaction rollback and why is it useful?"
* **Answer**: *"A transaction rollback is a feature of relational databases (like InnoDB in MySQL) that cancels all database operations performed during a transaction block if an error occurs. For example, if we successfully insert a booking but inserting the seats fails due to a network interruption, we call `$pdo->rollBack()`. This ensures that we don't end up with orphan bookings in the database."*

#### Q8: "How does the search filter on the homepage work?"
* **Answer**: *"When the user types in the search bar, the form submits a GET request containing the search query. PHP queries the database using `LIKE` filters (e.g. `title LIKE :query OR genre LIKE :query`). We bind the query parameter wrapped in percentage wildcards (e.g., `%search_term%`) to find matching records."*

#### Q9: "What is the purpose of a database foreign key constraint?"
* **Answer**: *"Foreign keys enforce referential integrity. For example, in the `bookings` table, `user_id` is a foreign key referencing `user_id` in the `users` table. If we try to insert a booking for a user that does not exist, MySQL rejects the query. Furthermore, we use `ON DELETE CASCADE`, which means if a user deletes their account, all their corresponding booking records are automatically deleted by the database, preventing orphaned data."*

#### Q10: "How did you structure the CSS design to feel premium?"
* **Answer**: *"We avoided generic styles. We used variables for a dark-themed color system, typography from Google Fonts ('Poppins'), smooth transitions, flexbox and grid layouts, and glassmorphism (using `rgba()` background colors combined with `backdrop-filter: blur()`). This makes the UI feel clean and modern."*
