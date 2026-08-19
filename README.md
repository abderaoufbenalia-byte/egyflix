# EgyFlix Final v1

PHP 8 + MySQL movie/series platform with:
- responsive black/red frontend
- movies and series
- seasons/episodes
- streaming/download server architecture
- ad management
- admin dashboard
- search
- genre pages
- SEO-friendly routes
- CSRF-protected admin forms
- password hashing

## Installation
1. Create a MySQL database and user in cPanel.
2. Edit `config/config.php`.
3. Upload all files.
4. Visit `/install.php`.
5. Login at `/admin/login.php`.
6. Immediately change the temporary admin password and delete `install.php`.
7. Add only content/server URLs you are authorized to distribute.

## Important
The server URLs are stored per movie/episode. The admin UI in this version creates servers and the database is ready for associations; the next hardening pass should add edit/delete and per-title assignment screens if you need them.

Do not paste arbitrary third-party ad code into an untrusted admin account. Keep admin access private.
