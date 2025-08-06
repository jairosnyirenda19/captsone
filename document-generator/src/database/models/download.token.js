import { DataTypes } from 'sequelize';
import sequelizeInstance from '../instance/sequelize.js';

const DownloadToken = sequelizeInstance.define(
    'DownloadToken',
    {      
        uuid: {
            type: DataTypes.STRING(36),
            unique: true,
            primaryKey: true,
            defaultValue: DataTypes.UUIDV4
        },
        ipAddress: {
            type: DataTypes.STRING(15)
        },
        filename: {
            type: DataTypes.TEXT
        },
        token: {
            type: DataTypes.TEXT,
            unique: true
        },
        isUsed: {
            type: DataTypes.BOOLEAN,
            defaultValue: false
        },
        requestCount: {
            type: DataTypes.INTEGER,
            defaultValue: 0,
        },
        expiresAt: {
            type: DataTypes.DATE,
            allowNull: false
        },
        createdAt: {
            type: DataTypes.DATE,
            defaultValue: DataTypes.NOW
        },
        updatedAt: {
            type: DataTypes.DATE,
            defaultValue: DataTypes.NOW
        }
    },
    {
        tableName: 'downloadTokens'
    }
);

export default DownloadToken;