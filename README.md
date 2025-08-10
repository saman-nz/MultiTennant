# Multi-Tenant Onboarding System

## 📌 Overview
This is a Laravel multi-tenant onboarding application that allows separate tenant domains, user onboarding steps, and landlord management.

## 🚀 Features
- Multi-tenancy with subdomains
- Onboarding steps with database storage
- Role-based authentication
- Tenant-specific databases

## 🛠 Tech Stack
- Laravel 12
- MySQL / phpMyAdmin
- Composer & Artisan CLI

## 📦 Installation
```bash
git clone https://github.com/yourusername/your-repo-name.git
cd your-repo-name
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
