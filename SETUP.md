# PDF Flipbook Application - Setup Guide

## Overview
This is a Laravel 12 + Filament v4 application for managing and displaying PDF documents in a flipbook format. The application features:

- **Admin Panel** (Filament) for managing categories and documents
- **Public Website** for browsing and viewing documents as flipbooks
- **PDF.js** integration for rendering PDFs
- **Responsive design** with Tailwind CSS v4
- **Search & filter** functionality

---

## Prerequisites

- PHP 8.3+
- Composer
- Node.js & NPM
- PostgreSQL (or other database)
- Web server (Apache/Nginx) or PHP built-in server

---

## Installation & Setup

### 1. Configure Environment

Copy `.env.example` to `.env` and configure your database:

```bash
cp .env.example .env
```

Edit `.env`:
```
APP_NAME="Document Library"
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Create Storage Link

```bash
php artisan storage:link
```

### 6. Seed Database (Optional)

To create sample data for testing:

```bash
php artisan db:seed
```

This will create:
- 1 admin user (email: `admin@example.com`, password: `password`)
- 5 categories with sample documents
- Documents with external PDF links for testing

### 7. Build Frontend Assets

```bash
npm run build
```

Or for development with hot reload:

```bash
npm run dev
```

---

## Running the Application

### Development Mode

Use the convenient dev script that runs all services:

```bash
composer run dev
```

This will start:
- PHP development server (http://localhost:8000)
- Queue worker
- Laravel Pail (logs viewer)
- Vite dev server

### Manual Start

Alternatively, start services individually:

```bash
# PHP Server
php artisan serve

# Vite (in another terminal)
npm run dev
```

---

## Accessing the Application

### Public Website
- **URL**: http://localhost:8000
- Browse categories and view documents as flipbooks

### Admin Panel
- **URL**: http://localhost:8000/admin
- **Email**: admin@example.com
- **Password**: password

---

## Usage Guide

### Admin Panel

#### Managing Categories
1. Go to `/admin`
2. Click on "Categories" in the sidebar
3. Click "New" to create a category
4. Fill in:
   - **Name**: Display name (e.g., "Technical Documentation")
   - **Slug**: Auto-generated URL-friendly version
   - **Description**: Optional description
   - **Order**: For sorting (lower numbers appear first)
   - **Is Active**: Toggle to show/hide on public site

#### Managing Documents
1. Go to `/admin`
2. Click on "Documents" in the sidebar
3. Click "New" to create a document
4. Fill in:
   - **Category**: Select from dropdown
   - **Name**: Internal reference name
   - **Title**: Display title for users
   - **Description**: Optional description
   - **File OR Link**: 
     - Upload a PDF file (up to 50MB), OR
     - Provide external PDF URL
   - **Order**: For sorting within category
   - **Is Active**: Toggle to show/hide

**Important**: Either upload a file OR provide a link, not both.

### Public Website

#### Browsing Categories
- Visit the homepage to see all active categories
- Categories display as cards with document count
- Click any category to view its documents

#### Viewing Documents
- Documents display as cards in a grid
- Use the search bar to filter documents
- Click any document card to open the flipbook viewer

#### Flipbook Viewer Features
- **Navigation**: 
  - Click "Previous/Next" buttons
  - Use arrow keys (← →) on keyboard
- **Zoom**: Use zoom in/out buttons
- **Fullscreen**: Click fullscreen button
- **Page Info**: Current page and total pages displayed

---

## File Storage

### Uploaded PDFs
- Stored in: `storage/app/public/documents/`
- Publicly accessible via: `/storage/documents/`

### Storage Structure
```
storage/
└── app/
    └── public/
        └── documents/
            ├── your-file-1.pdf
            ├── your-file-2.pdf
            └── ...
```

---

## Database Structure

### Tables

#### `categories`
- `id` - Primary key
- `name` - Category name
- `slug` - URL-friendly slug
- `description` - Optional description
- `order` - Sort order
- `is_active` - Visibility toggle
- `timestamps`

#### `documents`
- `id` - Primary key
- `category_id` - Foreign key to categories
- `name` - Internal name
- `title` - Display title
- `file` - Path to uploaded file (nullable)
- `link` - External PDF URL (nullable)
- `description` - Optional description
- `order` - Sort order
- `is_active` - Visibility toggle
- `timestamps`

---

## API Routes

### Public Routes
- `GET /` - Landing page (categories list)
- `GET /categories/{slug}` - Category page (documents list)
- `GET /documents/{id}` - Document viewer (flipbook)

### Admin Routes
- `GET /admin` - Filament admin panel
- All Filament resources under `/admin/*`

---

## Troubleshooting

### PDF Not Loading
1. Check if file exists in `storage/app/public/documents/`
2. Verify storage link: `php artisan storage:link`
3. Check file permissions (should be readable)
4. For external links, ensure URL is accessible and CORS-enabled

### Search Not Working
1. Clear cache: `php artisan cache:clear`
2. Check database connection
3. Verify documents are active (`is_active = true`)

### Admin Panel Issues
1. Clear config: `php artisan config:clear`
2. Rebuild Filament cache: `php artisan filament:cache-components`
3. Check user is created in database

### Frontend Not Loading
1. Build assets: `npm run build`
2. Clear cache: `php artisan cache:clear`
3. Check Vite is running: `npm run dev`

---

## Testing

Run the test suite:

```bash
php artisan test
```

Or using Pest directly:

```bash
./vendor/bin/pest
```

---

## Production Deployment

### Build Assets
```bash
npm run build
```

### Optimize Laravel
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### File Permissions
```bash
chmod -R 755 storage bootstrap/cache
```

### Environment
- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Configure proper database credentials
- Set up queue workers with Supervisor
- Configure web server (Nginx/Apache)

---

## Technology Stack

- **Backend**: Laravel 12, PHP 8.3
- **Admin**: Filament v4
- **Frontend**: Blade, Alpine.js, Tailwind CSS v4
- **PDF Rendering**: PDF.js v4
- **Testing**: Pest v4, PHPUnit v12
- **Build Tool**: Vite v7
- **Database**: PostgreSQL (configurable)

---

## Support & Documentation

- Laravel Documentation: https://laravel.com/docs/12.x
- Filament Documentation: https://filamentphp.com/docs/4.x
- PDF.js Documentation: https://mozilla.github.io/pdf.js/

---

## License

This application is open-sourced software licensed under the MIT license.
