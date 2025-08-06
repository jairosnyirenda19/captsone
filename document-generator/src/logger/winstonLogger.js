
import { createLogger, format, transports } from 'winston';
import fs from 'fs';
import path from 'path';
import config from "../config/index.js";
import { getCurrentDate, toUpperCase } from "../utilities/index.js";

const { combine, timestamp, label, printf } = format;

const getLogFile = (filename) => {
    const logDirectory = path.join(config.storageDirectory, 'logs');
    if (!fs.existsSync(logDirectory)) {
        fs.mkdirSync(logDirectory);
    }
    const dateTodayLog = getCurrentDate();
    const logFile      = path.join(logDirectory, `${filename}-${dateTodayLog}.log`);

    if (!fs.existsSync(logFile)) {
        const createStream = fs.createWriteStream(logFile);
        createStream.end();
    }
    return logFile;
};

const customFormat = printf(({ level, message, label, timestamp }) => {
    return `${toUpperCase(level)} [${toUpperCase(label)}] ${timestamp}: ${message}`;
});

const customTimestamp = () => {
    return new Date(new Date().toLocaleString('en', {timeZone: config.timezone}))
}

const winstonLogger = createLogger({
    level: 'info',
    format: combine(
        label({ label: config.name }),
        timestamp(),
        customFormat
    ),
    transports: [
        new transports.File({ filename: getLogFile('error'), level: 'error' }),
        new transports.File({ filename: getLogFile('app') }),
    ],
});

export default winstonLogger;