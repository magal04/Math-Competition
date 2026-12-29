# Math Competition

<<<<<<< HEAD
A PHP and MySQL web application where users can create an account, sign in, answer randomly generated addition questions, and review their results.

## Features currently implemented

- Account registration with password hashing (`password_hash`).
- Login using `password_verify` and PHP sessions.
- Login-protected game and dashboard pages.
- Ten randomly generated addition questions per game.
- Server-side answer checking and score calculation.
- MySQL score storage and per-user dashboard statistics.
- Recent game history.

## Technology stack

- PHP 8+
- MySQL / MariaDB
- HTML and CSS
- JavaScript is not currently required for the server-controlled game flow
- XAMPP for local development

## Project structure

```text
Math-Competition/
├── config/
│   └── db.php
├── database/
│   └── schema.sql
├── index.php
├── register.php
├── dashboard.php
├── game.php
├── logout.php
├── style.css
├── .env.example
├── .gitignore
└── README.md
```

## Run locally with XAMPP

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy this folder into XAMPP's `htdocs` directory.
4. Open phpMyAdmin and import `database/schema.sql`.
5. Confirm the database connection settings in `config/db.php`. The default values are intended for a standard local XAMPP setup (`localhost`, user `root`, empty password, database `math_competition`).
6. Open `http://localhost/Math-Competition/` in your browser.

If your local MySQL root account has a password, set the `DB_PASSWORD` environment variable or adjust your local configuration without committing credentials.

## Database tables

- `users`: account name, email, password hash, and creation time.
- `scores`: one completed game's score and timestamp, linked to its user.

The schema is based on the column names used by the supplied PHP source. Back up an existing database before applying schema changes.

## Security and known limitations

This is a learning project and has not yet been independently security-audited or prepared for production deployment. Before public deployment, add CSRF protection to state-changing forms, strengthen session cookie settings, review error handling and database failure paths, and test authorization and input validation. Do not commit real credentials, database backups containing user data, or private information.

The current game marks a game complete even if the final score insert fails; this should be corrected so a failed save can be retried. The login and registration files also enable PHP error display and should use production-safe error logging instead.

## Author

Created as a full-stack web development learning project.
=======
A web-based Math Competition application built as a full-stack web development project.

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL

## Project Overview

The purpose of this project is to develop a web application where users can participate in math competitions and interact with a database-driven system.

## Planned Features

- User registration and login
- User dashboard
- Interactive math questions
- Score tracking
- Leaderboard

## Development Tools

- Visual Studio Code
- XAMPP
- Apache
- MySQL

## Learning Objectives

This project helps develop practical skills in frontend development, backend programming, database integration, debugging, and software testing.

## Project Status

Currently under development.
>>>>>>> a9e814ade75c5e5386dec65d7bdbc97ccb54544f
