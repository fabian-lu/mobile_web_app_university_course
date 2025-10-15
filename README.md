# Anna - Digital University Assistant

> **Note:** This was my first-ever end-to-end web/software project, completed in 2020 as a university course project. It represents an important learning milestone in my software engineering journey, though it contains many architectural issues that I've learned to avoid since then.

## ⚠️ Historical Context

This project was developed **before the era of modern LLMs** (pre-ChatGPT). At the time, the state-of-the-art for conversational AI required using Google's **Dialogflow** for natural language processing. Much of the complexity in this codebase stems from working within those constraints and my limited experience at the time.

**Language Note:** Most of the application interface, code comments, and documentation are in **German**, as this was a German university project.

## Project Overview

**Anna** (short for "Assistent für Nachrichten und Neuigkeiten im Alltag" - Assistant for News and Updates in Daily Life) is a web-based chatbot designed to help university students access information about:

- 📚 Courses, modules, and study programs
- 👨‍🏫 Professors and their contact information
- 🏫 Buildings, rooms, and campus navigation
- 📅 Exam schedules and booking management
- 📄 Course materials and lecture recordings
- 🍽️ Cafeteria (Mensa) opening hours and menus
- 📧 University news and announcements
- 🌤️ Weather information

## Screenshots

### Chat Interface
The main conversational interface where students interact with Anna:

![Chat Layout](images/chat_layout.png)

### Login Page
User authentication for personalized access:

![Login Page](images/login_page.png)

### Notification Center
Stay updated with university announcements:

![Notification Center](images/notification_center.png)

### Map Integration
Campus navigation with integrated maps:

![Map Integration](images/map_integration.png)

### Calendar Integration
Export events and exam schedules to PDF:

![PDF Calendar Integration](images/pdf_calendar_inttegration.png)

### Lecture Videos
Access to recorded lectures:

![Lecture Video](images/lecture_video.png)

### System Architecture
MVC architecture overview:

![MVC System Overview](images/mvc_system_overwview.png)

### Database Design
Entity-Relationship Model:

![ERM](images/ERM.png)

## Technology Stack

### Backend
- **PHP 7.4** with **Laravel 7** framework
- **MySQL** database
- **Google Cloud Dialogflow** - NLP and intent recognition
- **Google Cloud APIs** - Calendar, Maps integration

### Frontend
- **HTML/CSS/JavaScript**
- **Laravel Mix** for asset compilation
- **Axios** for AJAX requests
- **SASS** for styling

### APIs & Services
- **OpenWeatherMap API** - Weather information
- **Google Maps API** - Campus navigation
- **Dialogflow API** - Natural language understanding

## Repository Structure

```
anna_university_project/
├── Anna/                          # Main Laravel application
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   └── NewController.php  # Main controller (⚠️ see issues below)
│   │   └── Models/                # Database models
│   ├── database/migrations/       # Database schema
│   ├── resources/
│   │   ├── views/                 # Blade templates
│   │   └── js/                    # Frontend JavaScript
│   ├── public/images/             # Application assets
│   ├── routes/                    # Application routes
│   ├── .env                       # Configuration (DB, API keys)
│   └── composer.json              # PHP dependencies
├── images/                        # Screenshots for documentation
├── Anna_Anleitung.pdf            # User guide (German)
└── report.pdf                     # Full project documentation (German)
```

## Documentation

- **`Anna_Anleitung.pdf`** - Brief user guide explaining how to interact with Anna
- **`report.pdf`** - Comprehensive project documentation (86 pages) covering:
  - Project requirements and analysis
  - System design and architecture
  - Implementation details
  - Testing and evaluation
  - Team organization and workflow

## What I Learned (The Hard Way)

### Major Architectural Issues

Looking back at this code with more experience, here are the significant problems:

#### 1. **God Controller Anti-Pattern**
- **Issue:** All business logic concentrated in a single 1,219-line controller (`NewController.php`) with 31 methods
- **Problem:** Violates Single Responsibility Principle, makes testing impossible, creates tight coupling
- **What I Should Have Done:** Split into multiple controllers (ChatController, ModuleController, ExamController, etc.) and extracted business logic into service classes

#### 2. **Heavy Use of Global Variables**
```php
$GLOBALS['isMap'] = False;
$GLOBALS['lat'] = '';
$GLOBALS['lon'] = '';
$GLOBALS['isCal'] = False;
// ... and many more
```
- **Problem:** Creates hidden dependencies, makes debugging nightmarish, thread-unsafe
- **What I Should Have Done:** Used proper state management (sessions, cache, or request attributes)

#### 3. **Hardcoded API Keys in Code**
```php
$apiKey = "33f70eaed763e47eef27ebe409241be8"; // Line 69
```
- **Problem:** Security risk, no environment separation
- **What I Should Have Done:** Store all credentials in `.env` file and use `config()` helper

#### 4. **No Service Layer**
- **Problem:** Controllers directly manipulate models and make API calls
- **What I Should Have Done:** Created service classes for Dialogflow integration, weather service, calendar service, etc.

#### 5. **Mixed Concerns**
- One controller handles: weather, chat, login, maps, calendars, documents, videos, exams, etc.
- **What I Should Have Done:** Proper separation into domain-specific controllers and services

#### 6. **Direct Database Queries in Controller**
- **Problem:** No abstraction layer, business logic in wrong place
- **What I Should Have Done:** Used repositories or query builders within service classes

#### 7. **No Dependency Injection**
- **Problem:** Hard to test, tightly coupled dependencies
- **What I Should Have Done:** Leveraged Laravel's IoC container properly

#### 8. **Insufficient Error Handling**
- **Problem:** Basic try-catch blocks without proper logging or recovery
- **What I Should Have Done:** Comprehensive error handling with logging, user-friendly error messages

### What I Would Do Differently Today

1. **Architecture:**
   - Implement proper MVC with service layer
   - Use Repository pattern for data access
   - Apply SOLID principles throughout

2. **Code Organization:**
   - Feature-based folder structure
   - Separate concerns properly
   - Extract reusable logic into helpers/traits

3. **API Integration:**
   - Create dedicated service classes for external APIs
   - Implement proper retry logic and error handling
   - Use Laravel's HTTP client instead of raw cURL

4. **Testing:**
   - Write unit tests for business logic
   - Integration tests for API endpoints
   - Use mocking for external dependencies

5. **Modern AI:**
   - Today, I would use OpenAI's GPT API or similar LLM instead of Dialogflow
   - Simpler integration, better natural language understanding
   - More flexible conversation flows

## Running the Project

### Prerequisites
- PHP 7.2.5 or higher
- MySQL or SQLite
- Node.js and npm
- Composer (for reinstalling dependencies)

### Quick Start (SQLite - No MySQL Required)

```bash
cd Anna

# Create SQLite database
touch database/database.sqlite

# Update .env file:
# Change DB_CONNECTION=mysql to DB_CONNECTION=sqlite
# Comment out DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Install dependencies
npm install

# Run migrations
php artisan migrate

# Compile assets
npm run dev

# Start development server
php artisan serve
```

Visit `http://localhost:8000`

### Full Setup (With MySQL)

```bash
cd Anna

# Create MySQL database
mysql -u root -p
CREATE DATABASE prose;
EXIT;

# Install dependencies
npm install

# Run migrations
php artisan migrate

# Compile assets
npm run dev

# Start server
php artisan serve
```

### ⚠️ Important Notes

- **Dialogflow Integration:** The Google Cloud credentials in the repository are from 2020 and likely expired. The chatbot NLP features will not work without valid credentials.
- **API Keys:** Some features (weather, maps) require valid API keys in the `.env` file
- **German Language:** The interface and database content are in German

## Reflections

This project was an invaluable learning experience. While it has many flaws by today's standards (and even by 2020 standards), it taught me:

- The importance of design patterns and architecture
- Why separation of concerns matters
- How to integrate external APIs and services
- Database design and migrations
- Frontend-backend communication
- The complexities of conversational AI (pre-LLM era)
- Team collaboration and version control

Every mistake in this codebase became a lesson that improved my subsequent projects. That's what makes it worth preserving - not as an example of good code, but as a reminder of growth and continuous learning in software engineering.

## Team

This was a group project developed by **Projektgruppe 5** during the summer semester 2020.

## License

This project was developed for educational purposes as part of a university course.
