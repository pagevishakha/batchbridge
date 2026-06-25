# BatchBridge

## Student Details

**Name:** Vishakha Talele  
**Roll Number:** 5024163

---

## Project Overview

BatchBridge is a Laravel-based knowledge-sharing platform designed to preserve valuable student experiences and pass them forward to future batches.

The platform helps students learn from:

- Hackathon experiences
- Project insights
- Internship journeys
- Leadership experiences
- Placement preparation strategies

---

## Technologies Used

- Laravel 12
- PHP
- MySQL
- Blade Templates
- HTML
- CSS

---

## Features

- Laravel MVC Architecture
- MySQL Database Integration
- Dynamic Knowledge Articles
- Search Functionality
- Responsive User Interface

---

## Screenshots

### 1. Landing Page

![Landing Page](screenshots/s1.jpeg)

### 2. Knowledge Categories

![Knowledge Categories](screenshots/s2.jpeg)

### 3. Dynamic Knowledge from Database

![Dynamic Knowledge](screenshots/s3.jpeg)

---


## Setup Instructions

1. Install Laravel Herd
2. Install MySQL
3. Create database:

```sql
CREATE DATABASE batchbridge;
```

4. Configure `.env`

```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=batchbridge
DB_USERNAME=root
DB_PASSWORD=
```

5. Run:

```bash
herd php artisan key:generate
herd php artisan migrate
```

6. Start application:

```text
http://batchbridge.test
```

---

Built by Vishakha Talele using Laravel and MySQL.