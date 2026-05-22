<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# 📡 Uptime Monitor API (Laravel)

A simple uptime monitoring system built with Laravel 13 that tracks website availability, stores check history, and runs scheduled health checks.

## 🚀 Requirements

* PHP 8.4+
* Composer
* Laravel 13.x
* SQLite (used for simplicity)

## 📦 Project Setup

### 1. Clone Repository

```bash
git clone https://github.com/kennietimmie/uptime-monitor
cd uptime-monitor
```


### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

Copy `.env` file:

```bash
cp .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```


### 4. Configure Database (SQLite)

Create SQLite database file:

```bash
touch database/database.sqlite
```

Then update `.env`:

```env
DB_CONNECTION=sqlite
```

### 5. Run Migrations

```bash
php artisan migrate
```

---

### 6. Start Local Server

```bash
php artisan serve
```

API will be available at:

```
http://127.0.0.1:8000
```

---

## ⏱ Scheduler Setup (IMPORTANT)

The uptime checks run via Laravel Scheduler.

### Manual testing

```bash
php artisan schedule:work
```


## 📡 API Endpoints

### Create Monitor

```
POST /api/monitors
```

### Body:

```json
{
  "url": "https://example.com",
  "check_interval": 5,
  "threshold": 3
}
```

---

## List Monitors

```
GET /api/monitors
```

---

## Monitor History

```
GET /api/monitors/{monitor}/history
```

Query params:

* `page`
* `per_page` (max: 100)

---

## 🧠 System Behavior

* URLs are checked periodically using Laravel Scheduler
* Each check stores:

  * status code
  * response time
  * uptime status
* Monitor status updates based on consecutive failures
* History is preserved for auditing

---

## 📊 Status Rules

| Condition       | Status                 |
| --------------- | ---------------------- |
| 2xx–3xx         | up                     |
| 4xx–5xx         | down                   |
| timeout/failure | down (status_code = 0) |

---

## 🔁 Failure Threshold Logic

A monitor is marked **DOWN only after N consecutive failures**:

```
threshold = 3
```

---

## 🧰 Key Command

```bash
php artisan monitors:check
```

Runs all monitoring checks.
