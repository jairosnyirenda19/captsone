# Capstone Document Generator

## Running the App

Start the app using [pm2](https://pm2.keymetrics.io/) to manage the Node.js process:

```sh
pm2 start src/index.js --name document-generator
```

You can adjust the port in your `.env` file (`APP_PORT`).

**Important:** Ensure this service is configured as an upstream for a reverse proxy like nginx. This allows you to route requests securely and efficiently. See the provided `nginx.txt` for an example configuration.
