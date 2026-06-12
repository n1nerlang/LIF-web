# LIF Web

This workspace contains a minimal SvelteKit frontend and a simple PHP login backend for the "lif" (Lua-styled npm) project.

Quick start

1. Frontend (SvelteKit)

Install dependencies and run dev server:

```bash
cd /workspaces/LIF-web
npm install
npm run dev
```

2. PHP backend

Start a PHP server (from this repo root) and configure a MySQL/MariaDB database using `sql/create_users.sql`.

```bash
# Start PHP built-in server (serves /php endpoints)
php -S 0.0.0.0:8000 -t php

# Create DB (example using mysql cli)
mysql -u root -p < sql/create_users.sql
```

The frontend login page posts to `/php/login.php` when the PHP server is available at the same origin or proxied.

Files added

- `package.json`, `svelte.config.js` — SvelteKit project metadata
- `src/routes` — SvelteKit pages: home, docs, projects, login
- `src/lib/ProjectCard.svelte` — project template component
- `php/` — PHP login endpoints and DB helper
- `sql/create_users.sql` — DB schema

Next steps

- Adjust DB credentials in `php/db.php` or export `DB_*` env vars.
- Optionally configure a reverse proxy to serve SvelteKit and PHP together.

Deploy example

- **Example URL:** https://lif-web.onrender.com — this is how your site might appear when deployed to Render.
- To deploy on Render: push this repo to a Git remote, create a Web Service for the SvelteKit app (Node), and a separate Web Service or static site for the `php/` endpoints (or host PHP behind a separate service). Ensure the DB (MySQL/MariaDB) is available and update `php/db.php` with the credentials or use environment variables on Render.

