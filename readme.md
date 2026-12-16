# Assignment Submission Portal

A clean, lightweight web application that allows students to submit their assignments online and view real-time submission statuses. Built using HTML5, CSS3, PHP, and MySQL.

## Features

- **Student Submission Form (`Assignment_Submition.html`):** Simple, responsive UI for entering student name, subject title, and uploading assignment files.
- **Automated File Handling (`upload.php`):** Validates file uploads, automatically creates an `uploads/` directory if it doesn't exist, stores the uploaded files, and records metadata in the database.
- **Real-Time Status Dashboard (`status.php`):** Displays all submitted records sorted by most recent, complete with visual status badges (`Submitted` / `Pending`) and formatted filenames.
- **Pre-configured Database Schema (`college_db.sql`):** Includes a ready-to-import SQL dump to set up the `college_db` database and `submission` table.

## Tech Stack

- **Frontend:** HTML5, CSS3 (Custom Flexbox & Card UI)
- **Backend:** PHP (MySQLi)
- **Database:** MySQL / MariaDB

## Project Structure

```text
├── Assignment_Submition.html   # Main assignment upload interface
├── upload.php                  # Backend script to process uploads and insert DB records
├── status.php                  # Dashboard displaying all submission records
├── db.php                      # MySQL database connection configuration
├── college_db.sql              # SQL file to create the database and table
└── uploads/                    # Auto-generated folder storing uploaded files