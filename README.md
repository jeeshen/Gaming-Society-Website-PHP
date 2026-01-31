# Gaming Society Event Management System

A web-based event management and ticketing system for gaming societies, featuring event booking, merchandise sales, QR code ticket generation, and comprehensive admin controls.

## Features
- User authentication and profile management
- Event browsing and booking with seat selection
- QR code ticket generation for booked events
- Merchandise store with shopping cart and checkout
- Email notifications for bookings and confirmations
- Admin panel for event and merchandise management
- Participant tracking and booking analytics
- Admin dashboard with charts and statistics
- Multi-seat booking support with visual seat maps

## Installation
```bash
# Clone the repository
git clone https://github.com/yourusername/gaming-society-event-system.git

# Navigate to project directory
cd gaming-society-event-system
```

## Configuration

### Database Setup
1. Create a MySQL database named `gamingsociety`
2. Import the database schema using phpMyAdmin or command line:
```bash
mysql -u root -p gamingsociety < gamingsociety.sql
```
3. Update database credentials in `includes/dbh.inc.php`:
```php
$serverName = "localhost";
$dBUserName = "root";
$dBPassword = "";
$dBName = "gamingsociety";
```

The database includes the following tables:
- `users` - User accounts and profiles
- `events` - Event information
- `seat` - Seat bookings
- `participants` - Event participants
- `merch` - Merchandise items

### Email Configuration
Update the SMTP settings in `send.php`:
```php
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password';
```

Note: For Gmail, you need to generate an app-specific password from your Google Account settings.

## Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- PHPMailer library (included)

## Project Structure
```
/css                    - Stylesheets
/includes              - Database connection and helper functions
/phpmailer             - Email library
/eventImage            - Event images
/merch                 - Merchandise images
/profilePicture        - User profile pictures
/qrCode                - Generated QR codes for tickets
/location              - Venue/location images
/sponsor               - Sponsor images
/activity              - Activity images
```

## Usage

### For Users
1. Sign up for an account at `signup.php`
2. Browse available events at `event.php`
3. Book events and select seats at `bookEvent.php`
4. View tickets and QR codes at `userViewTicket.php`
5. Purchase merchandise at `merch.php`
6. Manage profile and bookings at `profile.php`

### For Admins
1. Log in with admin credentials
2. Add/update/delete events via admin panel
3. Manage merchandise inventory
4. View participant lists and booking statistics
5. Access analytics dashboard at `adminChart.php`

## Default Login Credentials

### Admin Account
- Username: `admin`
- Password: `hello123`

### Member Account
- Username: `jees`
- Password: `hello123`

Note: Please change these default passwords after first login for security purposes.

## License
This project is for educational purposes.
