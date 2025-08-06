import app    from './app.js'
import config from './config/index.js';
import { pinoLogger, winstonLogger }    from './logger/index.js';

app.listen(config.port, () => {
  winstonLogger.info(`${config.name} - Running on: ${config.host}`)
})