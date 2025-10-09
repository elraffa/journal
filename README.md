# 📖 Journal App

A personal journaling application built with Laravel 12, featuring rich text editing, tagging, favorites, writing streaks, and analytics.

## Features

- ✍️ **Rich Text Editor** - Write with Trix WYSIWYG editor
- 🏷️ **Tagging System** - Organize entries with tags and filter by tag
- ⭐ **Favorites** - Star your best entries
- 🔥 **Writing Streaks** - Track consecutive writing days (don't break the chain!)
- 📊 **Writing Statistics** - View your writing analytics and progress
- 📧 **Daily Reminders** - Optional email reminders to write (configurable)
- 🎨 **Dark Mode** - Full dark mode support
- 📱 **Responsive Design** - Works on all devices

## Tech Stack

- **Framework:** Laravel 12
- **Authentication:** Laravel Breeze
- **Frontend:** Tailwind CSS, Alpine.js
- **Font:** Outfit (Google Fonts)
- **Database:** SQLite (local) / MySQL (production)

## Installation

```bash
# Clone the repository
git clone https://github.com/elraffa/journal.git
cd journal

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Create database
touch database/database.sqlite

# Run migrations
php artisan migrate

# Build assets
npm run build

# Start server
php artisan serve
```

## Database Compatibility

**Important:** This app supports both SQLite (local development) and MySQL (production).

When writing database queries that use date formatting functions, always check the database driver and use the appropriate function:

- **SQLite:** `strftime('%Y-%m', created_at)`
- **MySQL:** `DATE_FORMAT(created_at, '%Y-%m')`

Example:
```php
$driver = config('database.default');
$dateFormat = $driver === 'sqlite'
    ? "strftime('%Y-%m', created_at)"
    : "DATE_FORMAT(created_at, '%Y-%m')";
```

## Email Configuration

To enable daily writing reminders, configure email in `.env`:

**For Development (Mailtrap):**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
```

**For Production (Gmail):**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

Then add to cron:
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Color Scheme

The app uses an emerald/teal color scheme:
- Primary: `emerald-600` (#10b981)
- Secondary: `teal-600` (#14b8a6)

## License

MIT License
