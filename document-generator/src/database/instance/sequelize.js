import { Sequelize } from 'sequelize';
import config from '../../config/index.js';

const canLog = ((config.env === 'development' || config.env === 'local') && config.debug === true);

const sequelizeInstance = new Sequelize({
    dialect: 'sqlite',
    storage: config.databaseDirectory,
    logging: false,
});

export default sequelizeInstance;