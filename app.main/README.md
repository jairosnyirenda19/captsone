# Capstone Properties - Laravel Application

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

### 8. Document Storage Configuration

All generated receipts and documents are stored in an S3 bucket by default. Ensure you have the following environment variables set:

```
AWS_ACCESS_KEY_ID=""
AWS_SECRET_ACCESS_KEY=""
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET="capatone-enterprise-bucket"
AWS_USE_PATH_STYLE_ENDPOINT=false
```

If you do not need S3 storage, you can adjust the environment variable:

```
FILAMENT_FILESYSTEM_DISK="s3"
```

to use `local` storage instead:

```
FILAMENT_FILESYSTEM_DISK="local"
```