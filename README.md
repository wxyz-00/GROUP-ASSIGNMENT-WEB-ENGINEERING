# GROUP-ASSIGNMENT-WEB-ENGINEERING

## Group Members & Responsibilities

| # | Name | Matric Number | GitHub Username | Assigned Module(s) / Role |
|---|------|---------------|-----------------|---------------------------|
| 1 | AJWAIZZA NAJWA ALWANI BINTI EL JUMAIDIL | BI24110312 | [@ajwaizza](https://github.com/ajwaizza) | [Module 5: Document Management / Project Lead] |
| 2 | [Member 2 Full Name] | [BIxxxxxxxx] | [@username2](https://github.com/username2) | [Module 6: Weekly Logbook] |
| 3 | [Member 3 Full Name] | [BIxxxxxxxx] | [@username3](https://github.com/username3) | [Module 7: Supervisor Review & Feedback] |
| 4 | Ana Amyzah Binti Paul | [BI24110363] | [@wxyz-00](https://github.com/wxyz-00) | [Module 8: Student Dashboard & Progress Monitoring] |
| 5 | DK NUFAH HIDANAH BT PG MAZLAN| [BIxxxxxxxx] | [@nufahmazlan](https://github.com/nufahmazlan) | [Module 1-4: Improve and integrate UI/UX] |

# Industrial Training Portal (KK34703 – Project 2)

A web-based, mobile-first **Industrial Training Portal** developed for **KK34703: Web Engineering (Semester 1 2026/2027)** at the Faculty of Computing and Informatics (FKI), Universiti Malaysia Sabah. This system supports students throughout their industrial training journey—from checking eligibility and confirming placements to submitting weekly logbooks and receiving supervisor feedback.

---

## 📋 Table of Contents
- [Project Overview](#project-overview)
- [System Modules & Scope](#system-modules--scope)
- [User Roles & Workflow](#user-roles--workflow)
- [Tech Stack & Architecture](#tech-stack--architecture)
- [Folder Structure](#folder-structure)
- [Installation & Setup](#installation--setup)
- [Group Members & Responsibilities](#group-members--responsibilities)
- [AI Usage & Transparency](#ai-usage--transparency)

---

## Project Overview
The Industrial Training Portal streamlines the end-to-end industrial training process:

`Register` → `Check Eligibility` → `Explore Companies` → `Confirm Placement` → `Submit Documents` → `Start Training` → `Weekly Logbook` → `Supervisor Feedback` → `Monitor Progress` → `End Training`

Reference forms and guidelines are based on the [FKI UMS Industrial Training Download Centre](https://www.ums.edu.my/fki/index.php/info/download-centre/2-academic-form/3-undergraduate).

---

## System Modules & Scope

| # | Module | Scope | Description |
|---|--------|-------|-------------|
| 1 | **User & Student Profile Management** | Individual | Student registration, login, profile, programme, contact details, and user roles. |
| 2 | **Industrial Training Eligibility** | Individual | Required course checklist and academic transcript (PDF) upload to verify readiness. |
| 3 | **Company & Training Provider** | Individual | Directory of potential training providers with areas, locations, and opportunities. |
| 4 | **Industrial Training Placement** | Individual | Selected company details, position, training period, status, and acceptance letter upload. |
| 5 | **Document Management** | Group | Central repository for transcripts, acceptance letters, training forms, and PDF reports. |
| 6 | **Weekly Logbook** | Group | Weekly activity tracking with status flow (`Draft` → `Submitted` → `Reviewed/Approved`). |
| 7 | **Supervisor Review & Feedback** | Group | Enables academic supervisors to review eligibility, placements, and logbooks with feedback. |
| 8 | **Student Dashboard & Progress Monitoring** | Group | Visual overview of eligibility, placement, documents, logbooks, feedback, and pending actions. |

---

## User Roles & Workflow
- **Student:** Manages profile, checks eligibility, browses companies, confirms placement, uploads documents, maintains weekly logbooks, and tracks progress.
- **Academic Supervisor:** Reviews assigned students' eligibility, company selections, and weekly logbooks; provides comments and feedback.
- **Industrial Supervisor:** *(Extended/Secondary Scope)* Views assigned trainee info and provides workplace feedback/evaluation.
- **Industrial Training Coordinator:** *(Extended/Secondary Scope)* Manages overall student, company, and supervisor records, deadlines, and reports.

---

## Tech Stack & Architecture
- **Frontend:** [e.g., HTML5, CSS3, JavaScript, Bootstrap / React / Vue]
- **Backend:** [e.g., PHP / Laravel / CodeIgniter / Node.js]
- **Database:** [e.g., MySQL / MariaDB] (`database/database.sql`)
- **Design Pattern:** [e.g., MVC (Model-View-Controller)]

---

## Folder Structure
```text
GROUP-ASSIGNMENT-WEB-ENGINEERING/
├── database/
│   └── database.sql        # Database schema and sample seed data
├── system/                 # Web application source code
├── report.pdf              # Group project report (cover, architecture, DB, screenshots)
└── README.md               # Project documentation
