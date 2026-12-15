# BlueCurrent

BlueCurrent is a Laravel web application for an ocean-conservation initiative. It gives visitors information about the mission, ways to donate, and a way to get in touch or explore a partnership.

## Features

- Mission and ocean-conservation information
- Account registration, login, and profile management
- One-time and recurring donation records
- Subscription management for signed-in users
- Partner enquiry form and confirmed-partner listing
- Contact form and donation-support chatbot

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm

## Getting started

From the project directory, run the setup script:

```sh
composer run setup
```

This installs PHP and JavaScript dependencies, creates `.env` from `.env.example` if needed, generates the application key, runs database migrations, and builds the frontend assets. The default database connection is SQLite.

Start the local development processes:

```sh
composer run dev
```

The application will be available at the local URL shown in the command output.

## Configuration

Set these values in `.env` for local development and in your hosting provider's secret/environment-variable settings for production. The `.env.example` file lists the variables used by the app; never put real credentials in that template or commit `.env`.

### Chatbot

`CHAT_DRIVER` selects the chatbot provider: use `ollama` (the default) or `gemini`.

- For Ollama, set `OLLAMA_URL` and `OLLAMA_MODEL` to match a running Ollama service. The default URL is `http://127.0.0.1:11434`; on a server, this address must be reachable from the PHP application.
- For Gemini, set `GEMINI_API_KEY` to a key from Google AI Studio and optionally set `GEMINI_MODEL` to the model you want to use.

### Cloudflare Turnstile

Set `TURNSTILE_SITE_KEY` and `TURNSTILE_SECRET_KEY` to the site and secret keys from the Turnstile widget configured for your deployed domain. The site key is used by the browser; the secret key must remain server-side.

### Email

The default `MAIL_MAILER=log` writes outgoing messages to the Laravel log; it does not deliver email. To send email, select an SMTP service and fill in the credentials supplied by that provider:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=your-provider-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS=notifications@example.com
MAIL_FROM_NAME="${APP_NAME}"
PARTNER_TEAM_EMAIL=team@example.com
```

Use the host, port, and encryption settings specified by your email provider. `PARTNER_TEAM_EMAIL` is the address that receives new partnership enquiries; it is optional. Verify the sender domain with your provider so messages are deliverable.

## Production deployment

The exact steps depend on your hosting provider. For a typical Linux host or VM:

1. Provision PHP 8.3 or later with the extensions required by Laravel, Composer, and a database. Configure a persistent database; SQLite is suitable only when the host provides persistent writable storage. Back up the database.
2. Deploy the application code and install production PHP dependencies:

   ```sh
   composer install --no-dev --optimize-autoloader
   ```

3. Build the frontend assets as part of deployment (the build environment needs Node.js and npm):

   ```sh
   npm ci
   npm run build
   ```

4. Configure production environment variables securely: set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL` to the HTTPS site URL. Generate a unique `APP_KEY` once for this application and keep it stable across deploys. Configure the database, mail, chatbot provider, and Turnstile keys as needed.
5. Point the web server's document root at the app's `public/` directory, enable HTTPS, and allow the web-server user to write to `storage/` and `bootstrap/cache/`. Do not expose the repository root or `.env` over HTTP.
6. Run database migrations and prepare Laravel's storage/configuration:

   ```sh
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize
   php artisan db:seed
   ```

7. Check the deployed site, logs, database connectivity, outbound email, and any configured chatbot provider. Configure a process manager for queue workers or scheduled tasks if the deployed application uses them.

Do not run `composer run setup` as a production deployment command: it is intended for initial local setup and generates an application key. Keep production credentials in the host's secret manager or protected environment configuration, not in source control.

## Tests

Run the test suite with:

```sh
composer test
```
