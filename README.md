<div align="center">
  <h1>🏋️ Flow Gym</h1>
  <p>A full-featured gym management web application built with PHP and SQLite.</p>

  [![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
  [![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://www.sqlite.org/)
  [![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
  [![License: MIT](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)
  [![GitHub stars](https://img.shields.io/github/stars/RiquiFeup/flowgym?style=for-the-badge)](https://github.com/RiquiFeup/flowgym/stargazers)

  <!-- TODO: add images/logo.png -->
  <!-- TODO: add images/screenshot.png -->
</div>

---

## About The Project

**Flow Gym** is a multi-role gym management platform that supports Members, Trainers, and Admins through a clean PHP/SQLite backend. It follows a graceful-degradation architecture — all forms work via standard HTML POST with server-side redirects, and JavaScript progressively enhances them with AJAX for a seamless no-reload experience.

Key architectural highlights:
- **Role-based access control** — three distinct user roles (Member, Trainer, Admin) with scoped views and actions.
- **AJAX with graceful degradation** — forms fall back to full-page POST if JS is disabled, with no loss of functionality.
- **SQLite-backed relational schema** — covers users, classes, equipment, bookings, waitlists, plans, and trainer availability.
- **Waitlist automation** — when a full class has a cancellation, the next member on the waitlist is automatically enrolled.
- **Personal training booking flow** — members browse trainer availability slots and book one-on-one sessions; trainers confirm or cancel from their dashboard.

## Built With

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![SQLite](https://img.shields.io/badge/SQLite-003B57?logo=sqlite&logoColor=white)](https://www.sqlite.org/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)

## Features

**All users:**
- Register a new account and log in/out.
- Edit their profile — name, username, password, and profile photo.

**Members:**
- Browse the fitness class schedule, filtering by type, trainer, day, or time.
- Enroll in / cancel enrollment from upcoming classes (capacity-limited).
- View trainer profiles with specializations and assigned classes.
- Check real-time equipment availability in the training area.
- Leave ratings and reviews for attended classes.
- Join a **waitlist** when a class is full — auto-enrolled on cancellation.
- Track personal physical stats (weight, height, body fat %).
- Browse and subscribe to **tiered membership plans** (Normal / Premium).
- Book **one-on-one personal training sessions** from trainer availability slots.

**Trainers:**
- Manage their public profile (bio, specializations, certifications).
- View the roster of enrolled members for each class.
- Track and manage their assigned class schedule.
- Manage personal training availability; confirm, cancel, or complete bookings.

**Admins:**
- Full CRUD on members, trainers, and classes; assign trainers to classes.
- Manage gym equipment (add, update availability, remove).
- Elevate users to admin status.
- Monitor the contact form inbox from the admin dashboard.

## Getting Started

### Prerequisites

- **PHP 8.x** — available via [php.net](https://www.php.net/downloads) or your package manager.
- **SQLite3** CLI — used to initialise the database.

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/RiquiFeup/flowgym.git
   cd flowgym
   ```

2. Initialise and seed the database:
   ```bash
   sqlite3 database/flowgym.db < database/schema.sql
   sqlite3 database/flowgym.db < database/seed.sql
   ```

3. Start the built-in PHP server:
   ```bash
   php -S localhost:9000
   ```

4. Open your browser at `http://localhost:9000/pages/home.php`.

## Usage

After seeding, the following accounts are available for testing:

| Username | Password | Role |
|---|---|---|
| `carlos.admin` | `password123` | Admin |
| `monteiro` | `password123` | Admin |
| `ana.silva` | `password123` | Trainer |
| `joao.mota` | `password123` | Trainer |
| `rita.costa` | `password123` | Trainer |
| `miguel.f` | `password123` | Member |
| `sofia.m` | `password123` | Member |
| `tiago.l` | `password123` | Member |

## Project Structure

```
flowgym/
├── pages/          # PHP page entry points (home, login, register, booking, …)
│   ├── admin/      # Admin-only views
│   ├── auth/       # Login / register handlers
│   ├── member/     # Member-scoped views
│   └── trainer/    # Trainer-scoped views
├── templates/      # Shared HTML templates and partials
├── actions/        # Form action handlers (POST endpoints)
├── api/            # AJAX JSON endpoints
├── database/
│   ├── schema.sql  # Full relational schema
│   ├── seed.sql    # Demo data
│   └── models/     # PHP data-access classes
├── css/            # Stylesheets
├── js/             # Client-side AJAX and UI scripts
├── assets/         # Images and static assets
└── utils/          # Shared PHP utility functions
```

## License

Distributed under the MIT License. See [LICENSE](LICENSE) for details.

## Contact

GitHub: [@RiquiFeup](https://github.com/RiquiFeup)

---

[php-shield]: https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white
[sqlite-shield]: https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white
[license-shield]: https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge
[stars-shield]: https://img.shields.io/github/stars/RiquiFeup/flowgym?style=for-the-badge
