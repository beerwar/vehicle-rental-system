# Vehicle Rental Information System

## Requirements

Local PHP server with PDO MySQL support and MySQL or MariaDB.

## Database

Database name: `vehicle_rental_db`

Main table: `rentals`

## Setup

1. Place the project folder in the local web server's document root.
2. Import `database.sql` into a fresh local database.
3. Set the local database credentials in `config.php`. The defaults are for local XAMPP only. Keep real credentials out of Git.
4. Open the local URL below.

## Local URL

http://localhost/vehicle-rental-system/index.php

## Features

Create, list, view, edit, and delete records. Both dates must be real YYYY-MM-DD dates, and the return date must be later than the rental start. PHP checks required fields and case rules on both forms. Deletion requires confirmation.

## Website interface

The record list supports search and column sorting. Forms and tables adapt to small screens, and the navigation links back to the compilation and other systems.
