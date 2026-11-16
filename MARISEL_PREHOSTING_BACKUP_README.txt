MARISEL PRE-HOSTING SOURCE BACKUP
=================================

This archive is a sanitized source/data snapshot prepared from the uploaded project ZIP.
It is NOT a complete production deployment by itself. See the notes below.

PRESERVED
- Laravel application source, routes, config, migrations, tests and documentation.
- Python AI Engine source, raw/processed datasets, reports, models, outputs and raster data.
- storage/app/private and storage/app/public application files.
- public/build, public images, public assets, and frontend design references.
- composer.json/lock, package.json/lock, .env.example, and project reports.

INTENTIONALLY EXCLUDED
- .env: contains environment-specific secrets. Keep the original privately; never publish it.
- .git: repository history is not required for source deployment; retain the original ZIP locally if history is needed.
- root vendor/ and node_modules/: reinstall from the lock files on the target environment.
- Python virtual environments, bytecode, and test/tool caches.
- storage/framework and storage/logs: generated caches and logs; recreate writable framework directories on deployment.
- public/storage: its 31 files were byte-identical to storage/app/public; recreate the Laravel public storage link.
- database/database.sqlite: local SQLite file; it is not a MySQL export.

IMPORTANT BEFORE DEPLOYMENT
1. Export the actual MySQL database separately from phpMyAdmin or mysqldump. This archive does not contain that export.
2. Configure a new production .env privately. Do not upload .env to public repositories or share it.
3. composer.json requires PHP ^8.3 and Laravel ^13.17. Verify the host and PHP extensions before deployment.
4. ai-engine/README.md states Python 3.9+; check Python package requirements before running AI on the host.
5. No requirements.txt or pyproject.toml was found in the uploaded archive; establish the Python runtime dependencies from source/imports before deployment.
6. Run composer install and npm ci/npm run build as appropriate on the target platform.
7. Recreate public/storage with: php artisan storage:link
8. Ensure storage/ and bootstrap/cache are writable by the web process.
9. Do not run migrate:fresh, migrate:refresh, or db:wipe against production data. Back up first.
10. Do not expose MySQL or phpMyAdmin directly to the public internet.

SECURITY NOTE
The original uploaded archive contained a root .env file. This sanitized archive excludes it. If that file contains active passwords, tokens, or service credentials, rotate those credentials before public deployment. Do not regenerate an existing APP_KEY blindly; doing so can invalidate encrypted data and sessions.
