# AirAsia HW3 and HW4 - Testing Report

## Project Overview
This project is an AirAsia Rewards gift card management website built using PHP and SQLite. The application allows users to view, add, update, and delete gift cards.

## Functional Testing

| Test | Result |
|---|---|
| Display gift card list | Passed |
| View gift card details | Passed |
| Add a new gift card | Passed |
| Update an existing gift card | Passed |
| Delete a gift card | Passed |
| Prevent empty required fields | Passed |
| Reject negative gift card values | Passed |
| Reject negative reward points | Passed |

## Server-Side Validation Testing

I tested the Add Gift Card and Update Gift Card pages using terminal commands to send invalid information directly to the PHP server.

The Add Gift Card page returned the following errors:
- Enter a valid gift card value.
- Enter valid points required.

The Update Gift Card page returned the following errors:
- Enter a valid card value.
- Enter valid reward points.

Both pages rejected the invalid submissions.

## Automated Validation Tests

I created `tests/validation-tests.php` to test the reusable validation function.

The seven tests covered:
1. Valid gift card information
2. Empty gift card name
3. Empty gift card type
4. Negative gift card value
5. Negative reward points
6. Zero reward points
7. Nonnumeric gift card value

**Automated test results: 7 passed, 0 failed.**

## Issues and Fixes

During development, I fixed problems with the gift card Add, Update, and Delete pages. I also corrected the styling of the Update and Delete buttons so their text was visible.

I tested the application again after making these changes.

## Conclusion

The main gift card management features worked during manual testing. The PHP validation checks rejected invalid negative values, and all seven automated validation tests passed.
## HW4 Authentication and Authorization Testing

| Test | Result |
|---|---|
| Admin login | Passed |
| Standard customer login | Passed |
| Invalid username or password | Passed |
| Logout functionality | Passed |
| Admin navigation displays management options | Passed |
| Standard customer navigation hides management options | Passed |
| Admin can create a new customer | Passed |
| Newly created customer can log in | Passed |
| Standard customer cannot access card-add.php | Passed |
| Standard customer cannot access card-update.php | Passed |
| Standard customer cannot access card-delete.php | Passed |
| Standard customer cannot access cust-add.php | Passed |

## HW4 Issues and Fixes

During development, I corrected the navigation and gift card
details pages so that administrative buttons are only visible
to administrators. I also fixed the login page styling and
tested direct access to restricted pages.

## HW4 Conclusion

The application successfully supports authentication, logout,
role-based authorization, and customer account creation.
Standard customers can browse gift cards but cannot access
administrative functions. Restricted pages returned an
Access denied message during testing.
## HW4 Automated Regression Testing

I reran the automated validation tests after completing
the HW4 changes.

Results: 8 passed, 0 failed.

All eight gift card validation tests passed.
## HW4 Gift Card Redemption Testing

I logged in as pjones and successfully redeemed a Starbucks gift card for 2,500 reward points. I verified that the customer's balance decreased from 5,000 to 2,500 points.

I also attempted to redeem a gift card that required more points than the customer had available. The application correctly displayed an insufficient reward points message.

I used SQLite commands in the terminal to verify that the successful redemption was recorded in the database and that the unsuccessful redemption did not deduct additional points.

Results: All redemption tests passed.