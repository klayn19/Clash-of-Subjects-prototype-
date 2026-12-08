# Clash of Subjects System Manual

## 1. Purpose

Clash of Subjects is a Laravel-based educational system that combines subject games, quizzes, examinations, grade tracking, teacher communication, student missions, and class leaderboards.

It has three primary user roles:

- **Admin** - manages sections, students, and teachers.
- **Teacher** - manages assigned classes, questions, assessments, student scores, notes, and access codes.
- **Student** - plays games, takes quizzes and exams, redeems codes, views grades and teacher notes, completes missions, and checks leaderboards.

Related system diagrams are available in [`public/cos_entire_system_context_diagram.png`](public/cos_entire_system_context_diagram.png), [`public/use_case_diagram.png`](public/use_case_diagram.png), and [`public/use_case_diagram.svg`](public/use_case_diagram.svg).

## 2. System Requirements

- PHP 8.2 or later
- Composer
- Node.js 20 or later and npm
- SQLite for the included development database, or another Laravel-supported database
- A web server or the Laravel development server
- XAMPP on Windows is supported for local hosting
- Mail configuration for password-reset emails, teacher-welcome emails, and low-grade alerts
- For Unity gameplay, a modern browser with WebGL support

## 3. Installation

### 3.1 Local XAMPP installation

1. Place the project in `C:\xampp\htdocs\COS_LARAVEL`.
2. Open a terminal in the project directory.
3. Install dependencies:

   ```powershell
   composer install
   npm install
   ```

4. Create the environment file:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

5. Create or verify the SQLite database:

   ```powershell
   New-Item -ItemType File -Force database/database.sqlite
   php artisan migrate
   php artisan db:seed
   ```

6. Build frontend assets:

   ```powershell
   npm run build
   ```

7. Start the application:

   ```powershell
   php artisan serve
   ```

8. Open `http://127.0.0.1:8000`.

For Apache/XAMPP deployment, point the virtual host or Apache document root to the project's `public` directory.

### 3.2 Production deployment

The included `Dockerfile` builds the frontend, installs production PHP dependencies, caches Laravel configuration/routes/views, runs migrations, and seeds default accounts. Configure the deployment environment with:

- `APP_KEY`
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL`
- database settings
- mail settings
- `SESSION_DRIVER=file` or a suitable persistent session driver
- `CACHE_STORE=file` or a suitable persistent cache store

The deployment image runs:

```sh
php artisan migrate --force
php artisan db:seed --force
```

Do not expose the application's private reset, database, or mail settings.

## 4. Demo Accounts

The database seeder creates the following demo accounts when they do not already exist:

| Role | Login | Password |
| --- | --- | --- |
| Admin | `admin@cos.com` | `admin1234` |
| Teacher | `teacher@cos.com` | `teacher1234` |
| Student | `student@cos.com` | `student1234` |

These accounts are public demonstration credentials. Change or remove them before real-world deployment.

## 5. Accounts and Authentication

### 5.1 Login

On the login page:

- Students enter their 12-digit LRN or registered email.
- Teachers and admins enter their email address.
- Enter the password and submit the login form.

The system redirects the user to the dashboard matching their assigned role.

### 5.2 Student registration

To register a student account, the student provides:

- 12-digit LRN
- six-digit section enrollment code
- first and last name
- age
- email address
- optional parent email
- password

Passwords must contain at least six characters, one uppercase letter, one number, and one special character.

If the LRN exists in the student roster, the account is marked verified. Otherwise, the account can still be registered but is marked unverified.

### 5.3 Password reset

1. Select **Forgot Password**.
2. Enter the registered email address.
3. Enter the six-digit verification code sent to that email.
4. Enter and confirm the new password.

Reset codes expire after ten minutes and may be used only once.

### 5.4 Logout

Use the profile or account menu and select **Logout**. Logout clears the user's session.

## 6. Student Manual

### 6.1 Student dashboard

The student dashboard provides:

- Grade history and score trends
- Multiplayer match history and wins
- Daily missions and mission points
- Character unlock progress
- Teacher notes and notifications
- Quizbee history
- Links to the game and General Knowledge Arena

The dashboard synchronizes the student's section with their assigned classes when it is opened.

### 6.2 Grades

Grades can be filtered by subject and assessment type:

- Quiz
- Exam
- Manual grade

The score trend chart shows recent quiz and exam percentages for the selected subject.

### 6.3 Gameplay

Open **Gameplay** to launch the Unity arena. The available game depends on the selected mode:

- Standard gameplay
- Quizbee gameplay when an active Quizbee code is redeemed

Student scores, multiplayer wins, and assessment answers are recorded by the system. An exam code is required for teacher-assigned exam questions.

### 6.4 Exam and Quizbee codes

#### Quizbee code

1. Obtain a Quizbee code from the teacher.
2. Open the Quizbee code dialog on the student dashboard.
3. Enter the code.
4. Start Quizbee gameplay while the code remains valid.

Quizbee sessions show an answer history in the dashboard. Quizbee results are not entered as ordinary grades.

#### Exam code

1. Obtain the exam code for the exact class, subject, quarter, and assessment number.
2. Open the exam-code dialog.
3. Enter the code.
4. Start or continue the matching exam.

An exam code unlocks only the matching exam; it cannot be substituted for another exam.

### 6.5 General Knowledge Arena

The General Knowledge Arena lets a student practice randomized quiz or exam questions for:

- English
- Mathematics
- Science

Difficulty can be easy, medium, or hard. Difficulty is based on recorded student answer performance where available. Session practice scores are not normally saved as grade records.

### 6.6 Missions

Available missions include:

| Mission | Requirement | Reward |
| --- | --- | --- |
| Daily Login | Visit the dashboard today | 10 points |
| 3-Day Login Streak | Log in three consecutive days | 30 points |
| Play a Match | Complete one multiplayer match | 15 points |
| Win a Match | Win one multiplayer match | 20 points |
| Win 3 in a Row | Win three matches consecutively | 40 points |

Claim each completed mission from the mission panel. A mission reward can be claimed once. Points unlock characters and progress is displayed on the dashboard.

### 6.7 Leaderboard

For each assigned class and subject, the leaderboard ranks students by:

1. Average recorded score
2. Multiplayer wins

Only students enrolled in the selected class are shown.

### 6.8 Teacher notes

The notification bell shows recent teacher notes. To open the note, use **Mark as read** or **Mark all read**. Full notes are available in the **Teacher Notes** section.

## 7. Teacher Manual

### 7.1 Teacher dashboard

A teacher dashboard displays only the classes and subject assigned to the signed-in teacher. It provides tools for:

- managing enrolled students
- viewing student scores and analytics
- creating, editing, archiving, restoring, and deleting questions
- bulk uploading questions
- creating quizzes and exams
- setting assessment timers
- generating and viewing exam codes
- issuing Quizbee codes
- saving manual grades
- sending student notes and low-grade alerts
- printing teacher reports

### 7.2 Manage questions

Create questions with:

- subject
- quiz or exam type
- quarter
- assessment number
- question text
- four choices
- correct answer
- optional topic and learning competency
- optional explanation

The system checks for exact or near-duplicate questions in the selected assessment set.

Archived questions remain available for restoration but are excluded from normal gameplay and question pools. A submitted question set can be archived or restored as a group.

### 7.3 Assessment timers

Use the assessment timer settings to select:

- class
- subject
- quiz or exam
- quarter
- assessment number
- time limit

Saving the timer applies it to the matching assessment set.

### 7.4 Exam codes

When an exam set is prepared, generate or retrieve its eight-digit exam code. Share the code only with the students authorized to take that exact exam.

### 7.5 Quizbee codes

Use **Issue Quizbee Code** for a student or section. The issued code opens the Quizbee mode for the configured access period. Quizbee answer details can appear in the student's history and the teacher dashboard.

### 7.6 Student grades and analytics

Teachers can:

- filter students by subject or grade type
- view individual score history
- record a manual grade
- inspect per-question correct/incorrect/unanswered counts
- view the strongest and weakest student performance areas
- print a report

### 7.7 Low-grade notifications

For a low or failing score, use the low-grade alert action. The system can email the student and, when configured, the student's parent email.

### 7.8 Student notes

Enter a note for one or more students and save it. Notes appear in the student's notification panel and notes list.

## 8. Admin Manual

### 8.1 Admin dashboard

The admin dashboard is divided into student, teacher, and section management areas.

### 8.2 Manage sections

Administrators can:

- add a section
- edit a section name
- delete a section
- view the generated six-digit section enrollment code

Editing or deleting a section updates associated student and class assignments. Deleting a section removes class roster links and clears the section from students.

### 8.3 Manage students

Administrators can view all registered students and:

- update LRN
- update parent email
- change section
- verify or clear verification status
- view grade reports
- delete the student account

Deleting a student removes related roster entries, grades, notes, and Quizbee access records.

An LRN is unique and must contain exactly twelve numeric digits.

### 8.4 Manage teachers

Administrators can create a teacher by providing:

- first name
- last name
- email
- subject: English, Math, or Science
- assigned sections
- password

The system creates a class record for every assigned section and sends a teacher welcome email.

Administrators can also:

- assign or change section assignments
- delete a teacher

Deleting a teacher removes associated classes and dependent records according to database relationships.

## 9. Mail Configuration

The system sends email for:

- password reset verification codes
- teacher-welcome notifications
- low-grade alerts
- parent low-grade alerts
- Quizbee session summaries

Configure `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, and `MAIL_FROM_NAME` in `.env`. Use `MAIL_MAILER=log` for local testing if real email delivery is not required.

## 10. Database and Backup

### 10.1 SQLite

The development configuration uses `database/database.sqlite`. Back up this file together with:

- `storage/app`
- uploaded or generated application files
- `.env`

Stop application writes before copying the SQLite file to avoid an inconsistent backup.

### 10.2 Migrations

To apply database changes:

```powershell
php artisan migrate
```

To roll back the latest migration batch:

```powershell
php artisan migrate:rollback
```

To rebuild a local database:

```powershell
php artisan migrate:fresh
php artisan db:seed
```

The `migrate:fresh` command deletes all database data and should never be used on production unless complete data loss is intended.

## 11. Maintenance and Troubleshooting

### Clear cached application data

```powershell
php artisan optimize:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### Rebuild frontend assets

```powershell
npm install
npm run build
```

### Run tests

```powershell
php artisan test
```

### Common problems

| Problem | Likely cause | Resolution |
| --- | --- | --- |
| Login fails | Wrong LRN/email/password or account missing | Verify credentials; run the seeder if demo accounts are missing |
| Registration says section code is invalid | Enrollment code is incorrect or section was deleted | Verify the section code in the admin dashboard |
| Mail is not received | Mail server settings are missing or log mailer is selected | Check `.env`, logs, and mail provider credentials |
| Exam code is rejected | Code belongs to another class, subject, quarter, or assessment | Obtain the code for the exact assessment |
| Unity build does not load | Assets or WebGL browser support unavailable | Rebuild assets and verify `public/unitygame` or `public/unitygameQuizbee` |
| Database migration fails | Database file or permissions are missing | Create the SQLite file and verify PHP/database permissions |
| Unauthorized dashboard redirect | User session role does not match the page | Log out and sign in with the correct role |

## 12. Security Practices

- Replace all demo account passwords before production use.
- Keep `.env` private and never commit it to source control.
- Use a unique strong `APP_KEY` in production.
- Set `APP_DEBUG=false` in production.
- Restrict access to database backups and email credentials.
- Remove or disable unused admin and demo accounts.
- Periodically review teacher assignments, section rosters, and access codes.

## 13. Support Log Checklist

When reporting a system issue, include:

1. date and time
2. user role
3. page or feature
4. exact error message
5. steps taken before the error
6. browser and browser version
7. relevant section, subject, or assessment
8. Laravel log entry from `storage/logs/laravel.log`
