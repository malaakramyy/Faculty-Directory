# Online Faculty Staff Directory for Multi-University

Software Engineering (CSC3201) - Phase 2 - **Group D4** - Egyptian Chinese University, Faculty of Computers and Information Systems.

A web system where visitors browse universities, departments and faculty members, search by name, filter by university, department, course or expertise, and open a full profile. Administrators log in to manage universities, departments, faculty, courses, expertise areas, professional interests and the links between them.

**Stack:** PHP 8 (MVC, no framework) - MySQL / MariaDB (InnoDB, PDO prepared statements) - Bootstrap 5.3 (CDN) - Apache (XAMPP).

| | |
|---|---|
| Test execution video | https://drive.google.com/file/d/1kwCTKfMhZohPakDjAyx69EDa94B9xMeJ/view |
| Jira (Scrum board) | https://malakramykhatab.atlassian.net/jira/software/projects/SCRUM/boards/1/backlog |
| SRS (Phase 2) | [docs/SRS_Phase2_OnlineFacultyStaffDirectory_Group_D4_v2.0.pdf](docs/SRS_Phase2_OnlineFacultyStaffDirectory_Group_D4_v2.0.pdf) |
| Test cases (30, all Pass) | [docs/Faculty_Directory_Test_Cases.xlsx](docs/Faculty_Directory_Test_Cases.xlsx) |
| Poster (A3) | [docs/poster/Faculty_Directory_Poster_A3.pdf](docs/poster/Faculty_Directory_Poster_A3.pdf) |

## Screenshots
| | |
|---|---|
| ![Home](docs/screenshots/s03_home_public.png) | ![Search](docs/screenshots/s05_search_filter.png) |
| ![Profile](docs/screenshots/s06_profile.png) | ![Dashboard](docs/screenshots/s02_dashboard.png) |

## Run it (XAMPP)
1. Copy the folder `faculty-directory` (this repository) into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open http://localhost/phpmyadmin -> tab **Import** -> choose `database/schema.sql` -> Go. Then import `database/seed.sql` the same way.
4. Open http://localhost/faculty-directory/
   - Public directory: no login.
   - Administrator: click "Admin login" -> username `admin`, password `Admin@123` (change it before real use).
5. If your MySQL has a password, edit `app/config/config.php`. The page needs Internet only to load Bootstrap from the CDN.

## Modules (worked and tested)
| # | Module | Controllers | Use cases | Test cases |
|---|--------|-------------|-----------|-----------|
| 1 | Admin Authentication | AuthController | UC-07, UC-08 | TC-01 to TC-06 |
| 2 | Faculty CRUD | FacultyController | UC-09, UC-10, UC-11 | TC-07 to TC-12 |
| 3 | Universities, Departments, Courses | UniversityController, DepartmentController, CourseController | UC-12, UC-13, UC-14 | TC-13 to TC-18 |
| 4 | Search, Filter, Profile (public) | DirectoryController | UC-01 to UC-06 | TC-19 to TC-24 |
| 5 | Catalogs and Associations | CatalogController, FacultyController::associations | UC-14, UC-15 | TC-25 to TC-30 |

## Architecture (MVC + patterns)
- **Controller** `app/controllers` (8 controllers): receives the request, validates input, calls repositories, chooses a view.
- **Model layer** `app/repositories` (7 repository files): all SQL, prepared statements only (Repository pattern).
- **View** `app/views`: HTML + Bootstrap, every output escaped with `e()`.
- **Core** `app/core`: `Router`, `Controller` (abstract base), `Auth`, `Validator`, `Database` (Singleton), helpers.
- **Patterns:** MVC, Front Controller (`public/index.php` + `Router`), Repository, Singleton (`Database`), Template View (layout header and footer).

URL format: `index.php?r=controller/action&id=..` for example `index.php?r=faculty/edit&id=3`.

## Folder map
```
public/index.php         front controller
app/config/config.php    database settings
app/core/                Router, Controller, Auth, Validator, Database (Singleton), helpers
app/controllers/         8 controllers
app/repositories/        7 repository files
app/views/               pages (layout, directory, auth, admin, university, department, faculty, course, catalog)
database/schema.sql      tables, keys, ON DELETE rules
database/seed.sql        sample data and the default administrator
docs/                    SRS, test cases, Q&A sheet, poster, UML diagrams, screenshots
```

## Known limitations
No pagination, no CSRF tokens, no login lock-out, default administrator password, Bootstrap loaded from a CDN. See section 16 of the SRS.

## Team (Group D4)
Nour Ayman, Habiba Moustafa, Jana Emad, Jana Ezzat, Jana Wael, Malak Ramy, Rana Tamer, Rawan Mohamed, Retaj Mahmoud, Omar Ashraf.
