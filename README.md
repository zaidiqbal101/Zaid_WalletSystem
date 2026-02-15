Laravel 12 Wallet System Project

— About This Project

This project is a simple but secure Wallet Gift Transfer System built using Laravel 12 with Breeze Authentication (Blade + Tailwind).

The goal of this project was to understand how real money-transfer systems handle:

User authentication

Balance management

Secure transactions

Race condition prevention

Proper database locking

It focuses heavily on backend transaction safety and preventing double spending.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

What This System Can Do

• Users can register and log in
• A wallet is automatically created for each user
• Each user starts with a default balance of 1000
• Users can send money (gift) to other users
• Users can see their last 10 transactions
• The system prevents race conditions and double spending

This is designed to simulate a simplified fintech-style wallet flow.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Main Features

Authentication
Laravel Breeze is used for authentication.
It includes Login, Register, Logout and session handling.

Wallet System
Every user gets a wallet automatically when they register.
The wallet balance is securely updated during transactions.

Gift Transfer Logic
Users can send money to another user.
The system ensures:

You cannot send money to yourself

The amount must be valid

The sender has sufficient balance

The transfer happens safely inside a database transaction

Row-level locking prevents multiple simultaneous deductions

Transaction History
The last 10 transactions are displayed on the dashboard.
Sent transactions appear in red.
Received transactions appear in green.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Security Implementation

This project focuses strongly on preventing double spending.

Database Transactions
The transfer logic runs inside:

DB::beginTransaction()
DB::commit()
DB::rollBack()

This ensures the entire transfer either succeeds completely or fails completely.

Row-Level Locking
The wallet rows are locked using lockForUpdate() before modifying balances.

If two transfer requests hit at the same time:

The first one locks the wallet

The second one waits

After the first completes, the second re-checks the balance

This prevents race conditions.

Validation

Receiver must exist

Sender cannot send to themselves

Amount must be positive

Balance must be sufficient

Error Handling
All transfer logic is wrapped in try-catch blocks.
Errors are logged properly.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Database Structure

Users Table
Default Laravel users table.

Wallets Table

id

user_id

balance

timestamps

Transactions Table

id

sender_id

receiver_id

amount

reference_id (unique)

status

timestamps

Indexes are added for better performance.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Test Users

For quick testing, two users are already available:

User 1
Email: zaid.iqbal.562@gmail.com

Password: Zaidiqbal@111

User 2
Email: testuser@gmail.com

Password: Zaidiqbal@111

You can test like this:

Login as User 1

Send a gift to User 2

Logout

Login as User 2

Verify updated balance and transaction history

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

How To Run The Project

Step 1 – Install dependencies

composer install
npm install
npm run dev

Step 2 – Configure environment

Update the .env file with your database details.

Step 3 – Run migrations

php artisan migrate

Step 4 – Start the server

php artisan serve

Open in browser:
http://127.0.0.1:8000