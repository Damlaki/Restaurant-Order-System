# Restaurant QR Menu Project

⚠️ **Important Note for Running the Project:**
This project relies on a local development environment and a secure tunnel to function correctly. The code and SQL database **cannot be launched or accessed** without running XAMPP and Ngrok first.

## Prerequisites
* **XAMPP**: Required to run the local server (Apache) and database (MySQL).
* **Ngrok**: Required to expose the local server to the internet via a static domain, allowing the QR codes to be scanned by external mobile devices.

## How to Run the System

1. **Start Local Servers:**
   * Open the XAMPP Control Panel.
   * Start the **Apache** module (configured to run on port `8081`).
   * Start the **MySQL** module.

2. **Start the Ngrok Tunnel:**
   * Open the Ngrok terminal.
   * Run the following command to link the local port to the static domain:
     ```bash
     ngrok http --domain=resident-crewless-yippee.ngrok-free.dev 8081
     ```
   * *Keep the Ngrok terminal open while using the system.*

3. **Database Setup (First Time Only):**
   * Access phpMyAdmin via `http://localhost:8081/phpmyadmin/`.
   * Create a database named `restaurant_db` and import the provided SQL file.

4. **Access the System:**
   * The live restaurant menu and admin dashboard are now accessible via the static Ngrok URL.
