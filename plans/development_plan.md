# Laravel Website Clone - Development Plan

## Project Overview

**Target Website:** https://iict.ruet.ac.bd/
**Project Type:** Academic Institution Website (Institute of Information and Communication Technology)
**Tech Stack:** Laravel 11+, Blade Templates, Bootstrap 5, MySQL

---

## 1. Website Structure Analysis

### Main Pages/Sections:
1. **Home Page** - Hero slider, featured sections, latest notices/events, quick links
2. **About Page** - Institute history, mission, vision, facilities
3. **Faculty/People** - List of faculty members with profiles
4. **Notices** - Academic notices, job circulars, announcements
5. **Events** - Upcoming events, seminars, workshops
6. **Gallery** - Image gallery with categories
7. **Contact** - Contact form, map, contact information
8. **Admission** - Online admission/application portal (NEW)

### UI/UX Features:
- **Color Scheme:** Blue (#0056b3 primary) and White
- **Framework:** Bootstrap 5
- **Components:** Sliders, dropdowns, animations, responsive design
- **Header:** Fixed navigation with dropdown menus
- **Footer:** Multiple columns with links, contact info, social media

---

## 2. Project Directory Structure

```
iict/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Frontend/
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── AboutController.php
│   │   │   │   ├── FacultyController.php
│   │   │   │   ├── NoticeController.php
│   │   │   │   ├── EventController.php
│   │   │   │   ├── GalleryController.php
│   │   │   │   ├── ContactController.php
│   │   │   │   └── AdmissionController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── NewsController.php
│   │   │       ├── NoticeController.php
│   │   │       ├── EventController.php
│   │   │       ├── FacultyController.php
│   │   │       ├── GalleryController.php
│   │   │       ├── SliderController.php
│   │   │       ├── PageContentController.php
│   │   │       ├── ProgramController.php
│   │   │       └── ApplicationController.php
│   │   └── Middleware/
│   │       └── AdminAuthMiddleware.php
│   ├── Models/
│   │   ├── News.php
│   │   ├── Notice.php
│   │   ├── Event.php
│   │   ├── Faculty.php
│   │   ├── Gallery.php
│   │   ├── Slider.php
│   │   ├── PageContent.php
│   │   ├── Program.php
│   │   └── Application.php
│   └── Providers/
├── config/
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_news_table.php
│   │   ├── 2024_01_01_000002_create_notices_table.php
│   │   ├── 2024_01_01_000003_create_events_table.php
│   │   ├── 2024_01_01_000004_create_faculty_table.php
│   │   ├── 2024_01_01_000005_create_gallery_table.php
│   │   ├── 2024_01_01_000006_create_sliders_table.php
│   │   ├── 2024_01_01_000007_create_page_contents_table.php
│   │   ├── 2024_01_01_000008_create_programs_table.php
│   │   ├── 2024_01_01_000009_create_applications_table.php
│   │   └── 2024_01_01_000010_create_admins_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── AdminSeeder.php
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── style.css
│   │   │   ├── responsive.css
│   │   │   └── admin.css
│   │   ├── js/
│   │   │   ├── main.js
│   │   │   └── admin.js
│   │   └── images/
│   │       ├── logo.png
│   │       ├── sliders/
│   │       ├── faculty/
│   │       └── gallery/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── master.blade.php
│   │   │   ├── header.blade.php
│   │   │   │   └── navigation.blade.php
│   │   │   └── footer.blade.php
│   │   ├── frontend/
│   │   │   ├── home.blade.php
│   │   │   ├── about.blade.php
│   │   │   ├── faculty/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── notices/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── events/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── gallery.blade.php
│   │   │   ├── contact.blade.php
│   │   │   └── admission/
│   │   │       ├── index.blade.php
│   │   │       ├── programs.blade.php
│   │   │       └── apply.blade.php
│   │   └── admin/
│   │       ├── layouts/
│   │       │   ├── master.blade.php
│   │       │   ├── sidebar.blade.php
│   │       │   └── header.blade.php
│   │       ├── dashboard.blade.php
│   │       ├── news/
│   │       ├── notices/
│   │       ├── events/
│   │       ├── faculty/
│   │       ├── gallery/
│   │       ├── sliders/
│   │       ├── programs/
│   │       └── applications/
│   └── lang/
├── routes/
│   ├── web.php
│   └── admin.php
├── storage/
├── tests/
├── .env
├── artisan
├── composer.json
└── package.json
```

---

## 3. Database Schema

### Tables:

#### 1. `news` Table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| title | VARCHAR(255) | News title |
| slug | VARCHAR(255) | URL slug |
| content | TEXT | Full content |
| image | VARCHAR(255) | Featured image |
| status | ENUM('active','inactive') | Visibility |
| is_featured | BOOLEAN | Featured news |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 2. `notices` Table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| title | VARCHAR(255) | Notice title |
| slug | VARCHAR(255) | URL slug |
| description | TEXT | Notice details |
| attachment | VARCHAR(255) | PDF/file |
| notice_date | DATE | Notice date |
| status | ENUM('active','inactive') | Visibility |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 3. `events` Table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| title | VARCHAR(255) | Event title |
| slug | VARCHAR(255) | URL slug |
| description | TEXT | Event details |
| image | VARCHAR(255) | Event image |
| event_date | DATETIME | Event date/time |
| location | VARCHAR(255) | Event venue |
| status | ENUM('active','inactive') | Visibility |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 4. `faculty` Table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| name | VARCHAR(255) | Full name |
| slug | VARCHAR(255) | URL slug |
| designation | VARCHAR(255) | Job title |
| department | VARCHAR(255) | Department |
| email | VARCHAR(255) | Email address |
| phone | VARCHAR(50) | Phone number |
| biography | TEXT | Bio/profile |
| image | VARCHAR(255) | Photo |
| research_interests | TEXT | Research areas |
| position | INT | Display order |
| status | ENUM('active','inactive') | Visibility |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 5. `gallery` Table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| title | VARCHAR(255) | Image title |
| category | VARCHAR(100) | Gallery category |
| image | VARCHAR(255) | Image path |
| description | TEXT | Image description |
| status | ENUM('active','inactive') | Visibility |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 6. `sliders` Table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| title | VARCHAR(255) | Slider title |
| subtitle | TEXT | Slider subtitle |
| image | VARCHAR(255) | Slider image |
| link | VARCHAR(255) | CTA URL |
| button_text | VARCHAR(50) | Button label |
| position | INT | Display order |
| status | ENUM('active','inactive') | Visibility |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 7. `page_contents` Table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| page_name | VARCHAR(100) | Page identifier |
| section | VARCHAR(100) | Section name |
| title | VARCHAR(255) | Section title |
| content | LONGTEXT | Section content |
| image | VARCHAR(255) | Optional image |
| status | ENUM('active','inactive') | Visibility |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 8. `programs` Table (NEW)
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| name | VARCHAR(255) | Program name |
| slug | VARCHAR(255) | URL slug |
| type | ENUM('undergraduate','graduate','phd') | Program type |
| duration | VARCHAR(50) | Duration |
| description | TEXT | Program details |
| eligibility | TEXT | Eligibility criteria |
| fees | DECIMAL(10,2) | Tuition fees |
| application_deadline | DATE | Last date to apply |
| seats | INT | Available seats |
| status | ENUM('open','closed','coming_soon') | Admission status |
| is_active | BOOLEAN | Visibility |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 9. `applications` Table (NEW)
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| application_id | VARCHAR(20) | Unique application number |
| program_id | BIGINT (FK) | Applied program |
| first_name | VARCHAR(100) | First name |
| last_name | VARCHAR(100) | Last name |
| email | VARCHAR(255) | Email address |
| phone | VARCHAR(20) | Phone number |
| gender | ENUM('male','female','other') | Gender |
| date_of_birth | DATE | DOB |
| nationality | VARCHAR(100) | Nationality |
| present_address | TEXT | Current address |
| permanent_address | TEXT | Permanent address |
| ssc_gpa | DECIMAL(4,2) | SSC result |
| hsc_gpa | DECIMAL(4,2) | HSC result |
| board_ssc | VARCHAR(100) | SSC board |
| board_hsc | VARCHAR(100) | HSC board |
| year_ssc | YEAR | SSC year |
| year_hsc | YEAR | HSC year |
| photo | VARCHAR(255) | Applicant photo |
| status | ENUM('pending','reviewed','accepted','rejected') | Application status |
| remarks | TEXT | Admin notes |
| submitted_at | TIMESTAMP | Submission time |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### 10. `admins` Table (NEW)
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Auto-increment |
| name | VARCHAR(255) | Admin name |
| email | VARCHAR(255) | Admin email |
| password | VARCHAR(255) | Hashed password |
| role | ENUM('admin','editor') | User role |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

---

## 4. Development Phases

### Phase 1: Laravel Project Setup
1. Install Laravel via Composer
2. Configure environment (.env)
3. Set up database connection
4. Install Bootstrap 5
5. Configure asset compilation (Vite/Mix)

### Phase 2: Database Design
1. Create migrations for all tables
2. Define relationships between models
3. Create seeders for sample data
4. Run migrations

### Phase 3: Frontend Template Development
1. Create master layout (header, footer)
2. Build navigation with dropdowns
3. Create home page with slider
4. Build all frontend pages including admission pages
5. Add CSS styling (matching original)
6. Add JavaScript for interactivity

### Phase 4: Admin Panel Development
1. Create admin authentication
2. Build admin dashboard
3. Create CRUD operations for all content types
4. **NEW:** Create program management
5. **NEW:** Create application management with status tracking

### Phase 5: Routes & Controllers
1. Define frontend routes including admission routes
2. Define admin routes
3. Create controller methods
4. Implement data fetching

### Phase 6: Testing & Optimization
1. Test all functionality
2. Ensure responsive design
3. Optimize performance
4. SEO optimization

---

## 5. Route Definitions

### Frontend Routes (web.php)
```php
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/faculty', [FacultyController::class, 'index'])->name('faculty');
Route::get('/faculty/{slug}', [FacultyController::class, 'show'])->name('faculty.show');
Route::get('/notices', [NoticeController::class, 'index'])->name('notices');
Route::get('/notices/{slug}', [NoticeController::class, 'show'])->name('notices.show');
Route::get('/events', [EventController::class, 'index'])->name('events');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Admission Routes (NEW)
Route::get('/admission', [AdmissionController::class, 'index'])->name('admission.index');
Route::get('/admission/programs', [AdmissionController::class, 'programs'])->name('admission.programs');
Route::get('/admission/apply/{slug}', [AdmissionController::class, 'apply'])->name('admission.apply');
Route::post('/admission/apply/{slug}', [AdmissionController::class, 'submitApplication'])->name('admission.submit');
Route::get('/admission/status', [AdmissionController::class, 'checkStatus'])->name('admission.status');
Route::post('/admission/status', [AdmissionController::class, 'checkStatus'])->name('admission.status.check');
```

### Admin Routes (admin.php)
```php
Route::get('/admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'authenticate']);
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('/admin/news', NewsController::class);
    Route::resource('/admin/notices', NoticeController::class);
    Route::resource('/admin/events', EventController::class);
    Route::resource('/admin/faculty', FacultyController::class);
    Route::resource('/admin/gallery', GalleryController::class);
    Route::resource('/admin/sliders', SliderController::class);
    Route::resource('/admin/pages', PageContentController::class);
    
    // New Admission Routes
    Route::resource('/admin/programs', ProgramController::class);
    Route::get('/admin/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/admin/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::put('/admin/applications/{id}/status', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
    Route::delete('/admin/applications/{id}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
    Route::get('/admin/applications/export', [ApplicationController::class, 'export'])->name('applications.export');
    
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
});
```

---

## 6. Admin Panel Features

### Dashboard
- Overview statistics (total news, notices, events, faculty, applications)
- Recent activities
- Quick links

### News Management
- List all news with pagination
- Create new news
- Edit existing news
- Delete news
- Toggle status (active/inactive)
- Featured news option

### Notice Management
- List all notices
- Upload PDF attachments
- Set notice date
- Create/Edit/Delete operations

### Event Management
- List all events
- Manage event details
- Set event date/time
- Create/Edit/Delete operations

### Faculty Management
- List all faculty members
- Manage profiles (name, designation, bio, research interests)
- Upload photos
- Set display order

### Gallery Management
- Upload images
- Categorize images
- Create/Edit/Delete operations

### Slider Management
- Add/Edit/Delete slider items
- Set order
- Upload slider images

### Page Content Management
- Edit content for different pages
- Update about page content
- Manage sections

### Program Management (NEW)
- List all programs (Undergraduate, Graduate, PhD)
- Create new program
- Edit program details (eligibility, fees, duration, deadline)
- Set admission status (open/closed/coming_soon)
- Manage available seats

### Application Management (NEW)
- View all applications
- Filter by program, status, date
- View application details
- Update application status (pending/reviewed/accepted/rejected)
- Add remarks/notes
- Export applications to CSV/Excel
- Download applicant documents

---

## 7. Admission Features (Frontend)

### Admission Home Page
- Welcome message
- Important dates
- Quick links to programs
- How to apply section

### Programs Page
- List all available programs
- Filter by type (Undergraduate/Graduate/PhD)
- Program details (duration, fees, eligibility)
- Apply now buttons

### Application Form
- Personal information
- Academic history (SSC, HSC)
- Document uploads (photo, certificates)
- Program selection
- Review before submission
- Confirmation email

### Application Status Check
- Enter application ID and email
- View current status
- View admission result

---

## 8. Key Considerations

### Design Requirements
- Use exact colors from original (Blue: #0056b3, White: #ffffff)
- Match all fonts (likely: Roboto, Open Sans, or system fonts)
- Reproduce all hover effects and animations
- Ensure 100% responsive design
- Match all spacing and padding

### Performance Requirements
- Lazy load images
- Optimize CSS/JS
- Use caching where appropriate
- Minimize database queries

### Security Requirements
- CSRF protection
- Input validation
- XSS prevention
- Secure authentication
- File upload validation (images, PDFs)

### Admission System Requirements
- Generate unique application IDs
- Validate academic records
- Secure document storage
- Email notifications
- Application fee integration (optional)

---

## 9. Development Workflow

1. **Step 1:** Initialize Laravel project and configure environment
2. **Step 2:** Create database migrations for all tables
3. **Step 3:** Set up models with relationships
4. **Step 4:** Create master layout with header/footer
5. **Step 5:** Build all frontend pages including admission pages
6. **Step 6:** Create admin authentication
7. **Step 7:** Build admin dashboard and CRUD operations
8. **Step 8:** Implement admission features
9. **Step 9:** Define all routes
10. **Step 10:** Test and verify functionality

---

## 10. Next Steps

Once this plan is approved, I will begin implementation starting with:
1. Creating the Laravel project structure
2. Setting up database migrations
3. Building the frontend templates

Please review this plan and let me know if you'd like to make any changes or have specific requirements to add.

---

## Summary of Changes Made

### Added Features:
1. **Admission Pages:**
   - Admission home page
   - Programs listing page
   - Online application form
   - Application status check

2. **New Database Tables:**
   - `programs` - Academic programs management
   - `applications` - Student application records
   - `admins` - Administrator accounts

3. **New Admin Features:**
   - Program management (CRUD)
   - Application management with status tracking
   - Export applications functionality
   - Application review workflow

4. **New Routes:**
   - Frontend admission routes
   - Admin program management routes
   - Admin application management routes
