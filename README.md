# SmartCycle

SmartCycle is a campus recycling web app built with PHP and MySQL. Students log what they recycle and where they drop it off. Verifiers review each entry, and coordinators track the impact of campus campaigns.

## What each user can do

| Role | Main tasks |
| --- | --- |
| General user | Log recycling, check submission history, browse campaigns, view the leaderboard and share upcycling tutorials. |
| Verifier | Review pending submissions, verify or flag entries, and monitor hub inventory. |
| Coordinator | Create campaigns, track participation, review impact summaries and curate tutorials. |
| Administrator | Manage accounts, recycling hubs, material categories and system settings, and view analytics. |

## Run locally with XAMPP

Use Apache, PHP with PDO MySQL and Fileinfo enabled, and MySQL or MariaDB. Start Apache and MySQL in the XAMPP Control Panel.

1. Open a terminal in your web root (usually `C:\xampp\htdocs` on Windows) and run:

   ```sh
   git clone https://github.com/Lara-meta/smartcycle.git smartcycle
   cd smartcycle
   mkdir Uploads
   ```

   Keep the folder name lowercase. [Login redirects](login.php) expect the app at `/smartcycle/`. Give the web server write access to `Uploads` for optional activity photos.

2. Open [phpMyAdmin](http://localhost/phpmyadmin/), create an empty database named `smartcycle`, and select it. Under **Import**, choose [database/smartcycle.sql](database/smartcycle.sql) and run the import. The file includes tables and sample data.

3. Check the database host, name, username and password in [includes/db.php](includes/db.php) against your local settings. Keep any credential changes out of Git.

4. Open [SmartCycle](http://localhost/smartcycle/) and [register a general user account](http://localhost/smartcycle/register.php).

## Try a recycling submission

1. Sign in and open **Log Activity**.
2. Select a recycling hub and material category, then enter a weight greater than zero. Optionally attach a JPG, PNG or WebP photo.
3. Submit the entry and check **Recycling History**. The new entry should appear as pending.
4. With a verifier account, open the pending queue to verify or flag the entry.

## Project structure

| Directory | Contents |
| --- | --- |
| [general_user/](general_user/), [verifier/](verifier/), [coordinator/](coordinator/), [admin/](admin/) | Pages for each role |
| [includes/](includes/) | Database connection, session checks and shared layout |
| [database/](database/) | SQL schema and sample data |
| [css/](css/) and [js/](js/) | Styles and browser scripts |
