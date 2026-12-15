# ReliefLoop – Stress Management System

ReliefLoop is a complete PHP and MySQL stress-management prototype. It includes registration and login, personalized dashboards, a 10-question educational stress assessment, mood tracking, relief activities, and progress charts.

## Start the application with XAMPP

1. Start **Apache** and **MySQL** from the XAMPP control panel.
2. Place this project at `/Applications/XAMPP/xamppfiles/htdocs/Stress_Management/` (the folder name used here is case-sensitive on macOS).
3. Open `http://localhost/phpmyadmin` in your browser.
4. Import `database.sql` or open its SQL in phpMyAdmin and run it.
5. Open `http://localhost/Stress_Management/`.

If you copy the project into `htdocs/stress_management/` instead, use `http://localhost/stress_management/`.

## Database credentials

The default settings in `db.php` are:

- Host: `localhost`
- Database: `stress_management`
- Username: `root`
- Password: empty

Change these values in `db.php` if your XAMPP MySQL credentials differ.

## Test the modules

1. Register a new account.
2. Log in with the registered email and password.
3. Open the dashboard to see live account statistics.
4. Complete the stress assessment and review the result.
5. Add, edit, or delete mood entries.
6. Start, pause, and reset the breathing timer.
7. Open My Progress to view recorded assessments and mood charts.
8. Use Logout to end the session.

The stress assessment is an educational self-reflection tool and not a clinically validated test or medical diagnosis.
