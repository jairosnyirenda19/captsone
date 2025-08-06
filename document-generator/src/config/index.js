import dotenv from 'dotenv';
dotenv.config();

const config = {
    env:      process.env.APP_ENV    || 'local',
    debug:    Boolean(process.env.APP_DEBUG)  || true,
    url:      process.env.APP_URL    || 'http://127.0.0.1',
    port:     process.env.APP_PORT   || 3000,
    host:     `${process.env.APP_URL || 'http://127.0.0.1'}:${process.env.APP_PORT || 3000}`,
    name:     process.env.APP_NAME   || 'HTML to PDF Utility',
    timezone: process.env.TIMEZONE   || 'Africa/Blantyre',
    secret:   process.env.APP_SECRET || null,
    apiKey:   process.env.API_KEY    || null,

    rootDirectory:       process.env.DIR_ROOT || '',
    storageDirectory:    (process.env.DIR_ROOT || '') +  process.env.DIR_STORAGE      || "/storage",
    tmpStorageDirectory: (process.env.DIR_ROOT || '') +  process.env.DIR_TEMP_STORAGE || "/storage/tmp",
    databaseDirectory:   (process.env.DIR_ROOT || '') +  process.env.DB_DIR           || "/src/database/storage/database.sqlite",
}

export default config;