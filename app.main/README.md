# Capstone Properties - Laravel Application

Follow these best practices to deploy your Laravel application securely and efficiently:

### 1. Environment Configuration
- Use the provided ENV file (supplied separately) for all environment variables, including APP_KEY, DB credentials, etc.
- Ensure `APP_ENV=production` and `APP_DEBUG=false` are set for production deployments.

### 2. Composer Dependencies
- Run `composer install` to install dependencies and optimize autoloading.


### 3. File Permissions
- Ensure `storage/` and `bootstrap/cache/` are writable by the web server.
- Run `sudo chown www-data:www-data -R storage/` and `sudo chown www-data:www-data -R bootstrap/cache/`

### 4. Web Server Configuration
- Point your web server (nginx or Apache) to the `public/` directory.
- Use HTTPS and configure SSL certificates.

### 5. Security
- Keep dependencies up to date.
- Regularly back up your database and files.
- Restrict access to sensitive files and directories.

### 6. Monitoring & Logging
- Monitor application logs in `storage/logs/`.
- Set up error reporting and alerting.

### 7. Additional Recommendations
- Use a reverse proxy (nginx) for better performance and security.