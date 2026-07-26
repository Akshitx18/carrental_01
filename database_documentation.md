# LuxeDrive — Complete Database Documentation

> **For Students**: This document explains every table, column, relationship, and design decision in the `car_rental` database. Use it as a reference when studying how the backend works.

---

## Database Overview

**Database Name**: `car_rental`  
**Engine**: InnoDB (supports foreign keys and transactions)  
**Charset**: utf8mb4 (supports emojis and all Unicode characters)  
**Total Tables**: 8

### Entity-Relationship Summary

```
users ──┬──< bookings >──── cars
        │        │
        │        └──< payments
        │        │
        │        └──< reviews >── cars
        │
        └──< contacts (no FK — anonymous submissions allowed)

admin (standalone — separate from users)
email_logs (standalone — references by ID only)
activity_logs (standalone — tracks all system events)
```

**Legend**: `──<` means "one-to-many" (one user has many bookings)

---

## Table Details

### 1. `users` — Customer Accounts

Stores registered customer accounts. Passwords are hashed using bcrypt via PHP's `password_hash()`.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique user identifier |
| `full_name` | VARCHAR(100) | NOT NULL | User's display name |
| `email` | VARCHAR(100) | NOT NULL, UNIQUE | Login credential & email notifications |
| `phone` | VARCHAR(20) | NOT NULL | Contact number |
| `password` | VARCHAR(255) | NOT NULL | Bcrypt hash (never store plain text!) |
| `license_number` | VARCHAR(50) | DEFAULT NULL | Driving license (optional at registration) |
| `city` | VARCHAR(100) | DEFAULT NULL | User's city (optional) |
| `status` | ENUM('active','inactive') | DEFAULT 'active' | Admin can deactivate accounts |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Registration timestamp |
| `updated_at` | TIMESTAMP | ON UPDATE CURRENT_TIMESTAMP | Last profile update |

**Why VARCHAR(255) for password?** Bcrypt hashes are always 60 characters, but we use 255 to accommodate future algorithm changes (e.g., Argon2 produces longer hashes).

**Why UNIQUE on email?** Prevents duplicate accounts. The application checks this before INSERT and returns a user-friendly error.

---

### 2. `admin` — Administrator Accounts

Separate from regular users. Admins access the `/admin/` panel to manage cars, bookings, and users.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique admin identifier |
| `username` | VARCHAR(50) | NOT NULL, UNIQUE | Admin login username |
| `password` | VARCHAR(255) | NOT NULL | Bcrypt hash |
| `full_name` | VARCHAR(100) | NOT NULL | Admin's display name |
| `email` | VARCHAR(100) | DEFAULT NULL | Admin's email |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Account creation time |

**Default admin**: username `admin`, password `admin123`  
**Why separate table?** Admins have different permissions and sessions (`$_SESSION['admin_id']` vs `$_SESSION['user_id']`). Keeping them separate simplifies authorization logic.

---

### 3. `cars` — Vehicle Listings

Stores all vehicle listings with complete specifications.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique car identifier |
| `name` | VARCHAR(100) | NOT NULL | Model name (e.g., "Phantom VIII") |
| `brand` | VARCHAR(50) | NOT NULL | Manufacturer (e.g., "Rolls Royce") |
| `model_year` | INT | NOT NULL | Year of manufacture |
| `car_type` | ENUM(9 values) | NOT NULL, DEFAULT 'sedan' | Category classification |
| `seats` | INT | NOT NULL, DEFAULT 4 | Passenger capacity |
| `fuel_type` | ENUM(4 values) | NOT NULL, DEFAULT 'petrol' | Fuel/power source |
| `transmission` | ENUM(2 values) | NOT NULL, DEFAULT 'automatic' | Gear type |
| `price_per_day` | DECIMAL(10,2) | NOT NULL | Daily rental rate in ₹ |
| `description` | TEXT | nullable | Detailed car description |
| `image` | VARCHAR(255) | DEFAULT 'default-car.jpg' | Image filename |
| `gallery` | TEXT | DEFAULT NULL | JSON array of additional images |
| `is_available` | TINYINT(1) | DEFAULT 1 | Quick availability toggle |
| `featured` | TINYINT(1) | DEFAULT 0 | Show on homepage carousel |
| `status` | ENUM('active','inactive') | DEFAULT 'active' | Soft delete support |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When car was added |
| `updated_at` | TIMESTAMP | ON UPDATE CURRENT_TIMESTAMP | Last modification |

**Car Types (ENUM)**: `sedan`, `suv`, `sports`, `luxury`, `convertible`, `coupe`, `hatchback`, `minivan`, `electric`

**Fuel Types (ENUM)**: `petrol`, `diesel`, `electric`, `hybrid`

**Why ENUM instead of a separate table?** For small, fixed-value lists that rarely change, ENUMs are simpler and faster. For a production system with many categories, a separate `car_types` table would be better.

**Why DECIMAL(10,2)?** Stores exact monetary values without floating-point rounding errors. `10,2` means up to 99,999,999.99.

---

### 4. `bookings` — Rental Reservations

Links users to cars with date ranges and pricing.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Booking reference number |
| `user_id` | INT | NOT NULL, FOREIGN KEY → users(id) | Who made the booking |
| `car_id` | INT | NOT NULL, FOREIGN KEY → cars(id) | Which car was booked |
| `pickup_date` | DATE | NOT NULL | Start of rental period |
| `return_date` | DATE | NOT NULL | End of rental period |
| `pickup_city` | VARCHAR(100) | NOT NULL | Delivery location |
| `license_number` | VARCHAR(50) | NOT NULL | Driver's license for this booking |
| `total_days` | INT | NOT NULL | Calculated: return - pickup dates |
| `total_amount` | DECIMAL(10,2) | NOT NULL | Calculated: days × daily rate |
| `status` | ENUM(5 values) | DEFAULT 'pending' | Booking lifecycle state |
| `admin_notes` | TEXT | DEFAULT NULL | Internal notes by admin |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When booking was created |
| `updated_at` | TIMESTAMP | ON UPDATE CURRENT_TIMESTAMP | Last status change |

**Booking Status Flow**:
```
pending → approved (after payment) → completed (after return)
pending → cancelled (by user or admin)
pending → rejected (by admin)
```

**Foreign Keys & ON DELETE CASCADE**: If a user is deleted, all their bookings are automatically removed. Same for cars. This maintains referential integrity.

---

### 5. `payments` — Payment Transactions

Records payment details linked to bookings.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Payment record ID |
| `booking_id` | INT | NOT NULL, FOREIGN KEY → bookings(id) | Associated booking |
| `user_id` | INT | NOT NULL, FOREIGN KEY → users(id) | Who made the payment |
| `amount` | DECIMAL(10,2) | NOT NULL | Amount charged |
| `payment_method` | VARCHAR(50) | DEFAULT 'credit_card' | How they paid |
| `card_last_four` | VARCHAR(4) | DEFAULT NULL | Last 4 digits for reference |
| `transaction_id` | VARCHAR(100) | DEFAULT NULL | Unique TXN ID (e.g., TXN3A7F...) |
| `status` | ENUM(5 values) | DEFAULT 'pending' | Payment processing state |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Payment timestamp |

**Why store only last 4 digits?** PCI compliance — never store full card numbers. The last 4 are used for display/reference only.

**Transaction ID**: Generated using `random_bytes(8)` converted to hex, prefixed with "TXN". This is cryptographically random and practically unique.

---

### 6. `contacts` — Contact Form Messages

Stores messages submitted through the contact form.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Message ID |
| `name` | VARCHAR(100) | NOT NULL | Sender's name |
| `email` | VARCHAR(100) | NOT NULL | Sender's email |
| `phone` | VARCHAR(20) | DEFAULT NULL | Sender's phone (optional) |
| `subject` | VARCHAR(200) | DEFAULT NULL | Message subject |
| `message` | TEXT | NOT NULL | Message body |
| `is_read` | TINYINT(1) | DEFAULT 0 | Admin read status |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When submitted |

**No foreign key to users**: Contact forms can be submitted by anonymous visitors (not logged in).

---

### 7. `email_logs` — Email Audit Trail

Tracks every automated email sent by the system.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Log entry ID |
| `recipient_email` | VARCHAR(100) | NOT NULL | Who received the email |
| `recipient_name` | VARCHAR(100) | DEFAULT NULL | Display name |
| `email_type` | ENUM(4 values) | NOT NULL | Category of email |
| `subject` | VARCHAR(255) | NOT NULL | Email subject line |
| `body` | TEXT | NOT NULL | Full HTML body (for debugging) |
| `reference_id` | INT | DEFAULT NULL | Related booking_id or user_id |
| `status` | ENUM('sent','failed') | DEFAULT 'sent' | Delivery result |
| `error_message` | TEXT | DEFAULT NULL | Error details if failed |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When sent |

**Email Types**: `registration`, `booking_confirmation`, `payment_receipt`, `booking_cancelled`

**Why store the full body?** For debugging — if a user says "I didn't get my email", you can look up exactly what was sent and whether it succeeded.

---

### 8. `reviews` — Customer Reviews

Stores ratings and feedback for rented vehicles.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Review ID |
| `user_id` | INT | NOT NULL, FOREIGN KEY → users(id) | Who wrote the review |
| `car_id` | INT | NOT NULL, FOREIGN KEY → cars(id) | Car being reviewed |
| `booking_id` | INT | NOT NULL, FOREIGN KEY → bookings(id) | Associated rental |
| `rating` | TINYINT | NOT NULL, CHECK (1-5) | Star rating |
| `review_text` | TEXT | DEFAULT NULL | Optional written feedback |
| `is_approved` | TINYINT(1) | DEFAULT 1 | Admin moderation flag |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When submitted |

**Why require booking_id?** Ensures only customers who actually rented the car can review it — prevents fake reviews.

---

### 9. `activity_logs` — System Audit Trail

Tracks all significant user and admin actions.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Log entry ID |
| `user_type` | ENUM('user','admin') | NOT NULL, DEFAULT 'user' | Who performed the action |
| `user_id` | INT | DEFAULT NULL | The acting user's ID |
| `action_type` | VARCHAR(50) | NOT NULL | Action identifier |
| `description` | VARCHAR(255) | NOT NULL | Human-readable description |
| `details` | TEXT | DEFAULT NULL | JSON/text with extra context |
| `ip_address` | VARCHAR(45) | DEFAULT NULL | Client IP address |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When it happened |

**Action Types**: `login`, `register`, `booking_created`, `payment_completed`, `booking_cancelled`, `car_added`, `car_updated`

**Why VARCHAR(45) for IP?** IPv6 addresses can be up to 45 characters long (e.g., `2001:0db8:85a3:0000:0000:8a2e:0370:7334`).

---

## Performance Indexes

| Index Name | Table | Columns | Purpose |
|------------|-------|---------|---------|
| `idx_bookings_user_status` | bookings | user_id, status | Dashboard: "my bookings" queries |
| `idx_bookings_car_status` | bookings | car_id, status | Availability checking |
| `idx_payments_booking` | payments | booking_id, status | Payment lookup by booking |
| `idx_cars_active` | cars | status, is_available, featured | Fleet page & homepage queries |
| `idx_email_logs_type` | email_logs | email_type, created_at | Admin email log browsing |
| `idx_contacts_read` | contacts | is_read, created_at | Admin inbox (unread first) |
| `idx_reviews_car` | reviews | car_id, is_approved, created_at | Car detail page reviews |
| `idx_activity_user` | activity_logs | user_type, user_id, created_at | User activity history |
| `idx_activity_action` | activity_logs | action_type, created_at | Action-based filtering |

---

## Common Query Examples

### Fetch all available cars of a specific type
```sql
SELECT * FROM cars 
WHERE status = 'active' AND is_available = 1 AND car_type = 'suv'
ORDER BY featured DESC, created_at DESC;
```

### Get a user's bookings with car details
```sql
SELECT b.*, c.name AS car_name, c.brand, c.image, c.price_per_day
FROM bookings b
JOIN cars c ON b.car_id = c.id
WHERE b.user_id = 5
ORDER BY b.created_at DESC;
```

### Check for date-range booking conflicts
```sql
SELECT COUNT(*) AS conflicts
FROM bookings
WHERE car_id = 1
  AND status IN ('approved', 'pending')
  AND pickup_date < '2026-04-20'   -- requested return date
  AND return_date > '2026-04-15';  -- requested pickup date
```

### Get average rating for a car
```sql
SELECT COALESCE(ROUND(AVG(rating), 1), 0) AS avg_rating
FROM reviews
WHERE car_id = 1 AND is_approved = 1;
```

### Dashboard statistics for a user
```sql
SELECT 
    COUNT(*) AS total_bookings,
    SUM(CASE WHEN status IN ('approved','pending') THEN 1 ELSE 0 END) AS active,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed,
    COALESCE(SUM(CASE WHEN status IN ('approved','completed') THEN total_amount ELSE 0 END), 0) AS total_spent
FROM bookings
WHERE user_id = 5;
```
