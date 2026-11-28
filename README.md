# AirAsia HW4 - Rewards Management System

## Project Description

This project is an AirAsia Rewards website built using PHP, SQLite, HTML, and CSS. The application includes user authentication, role-based permissions, customer account creation, and gift card management.

## Features

- User login and logout
- Admin and Standard customer accounts
- Display available gift cards
- View individual gift card details
- Admin-only gift card creation, updates, and deletion
- Admin-only customer account creation
- Restricted access to administrative pages
- Server-side gift card validation
- SQLite database storage

## How to Run

1. Open the project in GitHub Codespaces.
2. Open the terminal.
3. Start the PHP server using:

`php -S 0.0.0.0:8080 -t /workspaces/airasia-hw4`

4. Open Port 8080 in your browser.
5. Navigate to `login.php`.
6. Log in using an assignment test account.

## Testing

I manually tested login, logout, customer account creation, and account permissions. I also tested direct access to restricted administrative pages using a Standard account.

To run the automated gift card validation tests, enter:

`php tests/validation-tests.php`

Automated testing results: 8 passed, 0 failed.

Additional testing information is included in `test-report.md`.

## AI Assistance

I used ChatGPT to help with PHP features, authentication, authorization, and troubleshooting. I implemented the changes in GitHub Codespaces, corrected errors with AI guidance, and manually tested the website after making changes.

Additional information is included in `ai-use.txt`.