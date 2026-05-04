# Park My Spot

Park My Spot is a PHP and MySQL based vehicle parking management web application. It helps users register, log in, choose parking slots, submit vehicle entry details, calculate parking charges, view booking details, and share feedback.

## Features

- User registration and login
- Parking slot selection
- Vehicle entry form with owner and vehicle information
- Entry and exit time based parking charge calculation
- Booking verification details
- Feedback and contact forms
- Responsive pages built with HTML, CSS, JavaScript, Bootstrap, and PHP

## Screenshots

<p align="center">
  <img src="https://github.com/user-attachments/assets/7e87a848-f3c8-4ce1-b20a-a72d8c95bece" alt="Park My Spot home page" width="900">
</p>

<p align="center">
  <img src="https://github.com/user-attachments/assets/42f87264-ae91-4673-8ea8-b4158f84b459" alt="Park My Spot parking slot page" width="900">
</p>

<p align="center">
  <img src="https://github.com/user-attachments/assets/75ea3589-be43-4dc7-b163-c6c86d718e39" alt="Park My Spot vehicle entry page" width="900">
</p>


## Tech Stack

- Frontend: HTML, CSS, JavaScript, Bootstrap
- Backend: PHP
- Database: MySQL / MariaDB
- Local server: XAMPP, WAMP, MAMP, or any PHP/MySQL server

## Project Structure

```text
Park-My-Spot-main/
|-- home.html
`-- vehicle-parking/
    |-- index.php
    |-- login.php
    |-- registration.php
    |-- entry.php
    |-- otp.php
    |-- feedback.php
    |-- contactus.php
    |-- database.php
    |-- login_register.sql
    |-- vehicle-parking-db.sql
    |-- DATABASE FILE/
    |-- images/
    `-- project images/
```

## Requirements

Make sure the following tools are installed before running the project:

- PHP 5.6 or newer
- MySQL or MariaDB
- phpMyAdmin, optional but recommended
- Apache server, usually included with XAMPP/WAMP/MAMP

## Installation

1. Clone the repository:

```bash
git clone https://github.com/your-username/your-repository-name.git
```

2. Move the project folder into your local server directory:

For XAMPP on Windows:

```text
C:\xampp\htdocs\Park-My-Spot-main
```

3. Start Apache and MySQL from the XAMPP/WAMP/MAMP control panel.

4. Open phpMyAdmin in your browser:

```text
http://localhost/phpmyadmin
```

5. Create and import the required databases:

Create a database named:

```text
login_register
```

Import:

```text
vehicle-parking/login_register.sql
```

Create another database named:

```text
vehicle-parking-db
```

Import:

```text
vehicle-parking/vehicle-parking-db.sql
```

6. Check the database connection in:

```text
vehicle-parking/database.php
```

Default configuration:

```php
$hostName = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "login_register";
```

If your MySQL username or password is different, update this file.

7. Run the project in your browser:

```text
http://localhost/Park-My-Spot-main/vehicle-parking/home.html
```

## Default Login

You can register a new user from the registration page.

The database also contains a sample user in `login_register.sql`:

```text
Email: aktar@gmail.com
```

If the sample password is unknown, create a new account using the Register page.

Admin/sample details from the included project info file:

```text
Username: admin
Password: Password@123
```

## Main Pages

- `home.html` - Landing/home page
- `registration.php` - User registration
- `login.php` - User login
- `index.php` - Authenticated home page
- `slot.html` - Parking slot selection page
- `entry.php` - Vehicle entry and booking form
- `otp.php` - Booking details/verification page
- `feedback.php` - User feedback page
- `contactus.php` - Contact form

## Troubleshooting

If the project does not load correctly:

- Confirm Apache and MySQL are running.
- Confirm both databases are created and imported.
- Confirm the folder is inside `htdocs` or your server root.
- Check that `database.php` has the correct MySQL credentials.
- Use `http://localhost/...` instead of opening PHP files directly in the browser.
- Clear browser cache if CSS or images do not update.

## Future Improvements

- Add an admin dashboard for managing parking records
- Improve form validation and error handling
- Store slot availability fully in the database
- Add payment integration
- Add role-based access for users and administrators
- Improve mobile responsiveness

## License

This project is for educational and portfolio purposes. Add a license file if you plan to distribute or reuse it publicly.
