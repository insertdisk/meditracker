
<p align="center">
  <img src="images/meditracker-logo.png" alt="Meditracker Logo" width="500">
</p>

<p align="center">
  A Web-Based Medicine Inventory Management System
</p>

<p align="center">
  v1.0
</p>

**Meditracker** is a web-based medicine inventory management system designed to help users organize and monitor medicine stocks. It allows administrators to manage medicine records, track quantities, and monitor expiration dates through a simple user interface.

## v1.0 Demo Video
[![Meditracker Demo](https://www.youtube.com/watch?v=wrczwglyYB4)](https://www.youtube.com/watch?v=wrczwglyYB4)


## Features

- Admin login
- Medicine inventory
- Add, edit, and delete medicine records
- Timestamped logging
- Search for medicines
- Low-stock indicators
- Medicine expiration date tracking
- PDF Generation for low-stock and expiring records

  <p align="center">
  <img src="images/screenshot.png" alt="Meditracker Logo" width="1000">

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- MAMP

## Installation and Setup

1. Clone this repository:
   ```bash
   git clone https://github.com/insertdisk/meditracker.git
   ```
2. Move the project folder into your MAMP `htdocs` directory.
3. Start Apache and MySQL in MAMP.
4. Create a MySQL database named `medilog`.
5. Configure `db_connection.php` with your local database credentials.
6. Open the project in your browser:

   `http://localhost:8888/meditracker/`

## Database

Meditracker uses MySQL to store:
- Administrator accounts
- Medicine names and identification details
- Quantities and storage locations
- Expiration dates and remarks

## Project Information

**Project Type:** Web-Based Inventory Management System  
**Purpose:** Academic Project  
**Repository:** [GitHub – Meditracker](https://github.com/insertdisk/meditracker)

*Developed as a student group project.*
