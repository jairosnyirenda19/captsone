import crypto from 'crypto';
import DownloadToken from "../database/models/download.token.js";

export const createDownloadToken = async (filename, ipAddress) => {
    return await DownloadToken.create({
        filename,
        ipAddress,
        token:     crypto.randomBytes(32).toString('hex'),
        expiresAt: new Date(Date.now() + (24 * 60 * 60 * 1000)),
    });
};