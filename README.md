# InviteMe — Event Invite System

## Overview

**InviteMe** is a full-stack event management and invitation system built with Laravel 12. It streamlines the entire lifecycle of event planning — from creating events and managing guest lists, to sending multi-platform invitations, tracking RSVPs, and handling check-ins via QR codes.

---

## Problem It Solves

Managing large events (weddings, corporate gatherings, birthdays, graduations) involves juggling guest lists across spreadsheets, sending invitations through different channels manually, and tracking who confirmed or showed up — all disconnected and error-prone.

**InviteMe** centralizes all of this into one platform:

- **No more scattered guest lists** — import guests from Excel/CSV, manage them in one place
- **No more manual follow-ups** — send invitations via WhatsApp, Email, or SMS from a single dashboard
- **No more guessing attendance** — track RSVPs in real-time and check guests in with QR codes
- **No more blind planning** — analytics dashboard shows confirmation rates, attendance trends, and delivery stats

---

## Key Features

### Event Management
- Create, edit, duplicate, and manage events with full venue details
- Support for multiple event types: Wedding, Corporate, Birthday, Anniversary, Graduation
- Event status lifecycle: Draft → Active → Completed / Cancelled
- Cover image and location coordinates support

### Guest Management
- Add individual guests or bulk import via Excel/CSV
- Plus-one (double invite) support
- Auto-generated unique card numbers and QR codes per guest
- Track invitation status, RSVP response, and attendance per guest
- Export guest lists

### Multi-Platform Invitations
- Send invitations through WhatsApp, Email, or SMS
- Customizable invitation templates with dynamic variables (guest name, event details, QR code, etc.)
- Bulk sending with progress tracking
- Delivery status tracking: Pending → Sent → Delivered → Opened
- Retry mechanism for failed deliveries (up to 3 attempts)

### QR Code Check-In
- Generate unique QR codes per guest
- Scan-based check-in at the event
- Manual check-in fallback
- Track check-in/check-out times, late arrivals, and attendance duration
- Log device and location info per check-in

### Analytics & Reporting
- Event analytics dashboard (guest counts, confirmation rates, attendance rates)
- Invitation analytics (sent, delivered, opened, failed)
- Per-user activity statistics
- Recent activity feed

### User & Access Control
- User registration with email verification
- Role-based access control: Admin, Event Planner, Regular User
- Full audit trail — every action is logged with who, what, and when
- Profile management with avatar upload, timezone, and settings

---

## Tech Stack

| Layer            | Technology                                               |
| ---------------- | -------------------------------------------------------- |
| **Backend**      | Laravel 12 (PHP 8.2+)                                   |
| **Database**     | MySQL                                                    |
| **Frontend**     | Blade Templates, Tailwind CSS 3.1, Alpine.js 3.4        |
| **Build Tool**   | Vite 6                                                   |
| **Auth**         | Laravel Breeze (session-based)                           |
| **Roles/Perms**  | spatie/laravel-permission                                |
| **Audit Log**    | spatie/laravel-activitylog                               |
| **Excel I/O**    | maatwebsite/excel                                        |
| **QR Codes**     | simplesoftwareio/simple-qrcode                           |
| **Image**        | intervention/image                                       |
| **HTTP Client**  | Axios                                                    |
| **Testing**      | PHPUnit 11                                               |
| **Dev Env**      | Laravel Sail (Docker)                                    |

---

## Database Schema

```
users ──┐
        ├──< events ──┬──< guests ──┬──< invitations
        │             │             └──── attendances
        │             ├──< invitation_templates ──< invitations
        │             ├──< attendances
        │             └──< invitation_jobs
        └──< activity_log
```

**Core models:** User, Event, Guest, Invitation, InvitationTemplate, Attendance, InvitationJob

Each model logs activity changes automatically for a full audit trail.

---

## Architecture Highlights

- **Policy-based authorization** — `EventPolicy` ensures users can only access their own events
- **Eloquent scopes** for clean query filtering (`active()`, `upcoming()`, `confirmed()`, `byPlatform()`)
- **Database-driven queues, sessions, and cache** — no external dependencies like Redis needed
- **Template variable system** — invitation templates support dynamic placeholders replaced at send time
- **Bulk operations** — import/export guests, bulk send invitations with job tracking

---

## Getting Started

```bash
# Clone the repository
git clone https://github.com/your-username/event-invite-system.git
cd event-invite-system

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Build frontend assets
npm run dev

# Start the server
php artisan serve
```

---

## Project Status

**Completed:**
- Full event CRUD with duplication and status management
- Guest management with import/export and QR code generation
- Invitation template system with multi-platform support
- QR code-based check-in system
- Analytics dashboards
- Role-based access control and audit logging
- User profile management

**Planned:**
- Live WhatsApp, SMS, and Email API integrations
- Real-time notifications
- Advanced reporting and export
- Public RSVP page for guests

---

## What I Learned

- Designing a multi-model relational database with complex status tracking
- Implementing role-based access control with policies and Spatie permissions
- Building a QR code-based check-in flow
- Bulk data operations (Excel import/export) in Laravel
- Activity logging and audit trail design
- Template rendering with dynamic variable substitution

---

*Built by Efron Damasco*
