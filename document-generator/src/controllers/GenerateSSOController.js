import winstonLogger from '../logger/winstonLogger.js';
import { createDownloadToken } from '../services/DownloadTokenService.js';

export const generateSSO = async (req, res) => {
    try {
        const { filename } = req.body;

        const downloadToken = await createDownloadToken(filename, req.ip);

        return res.status(201).json({
            status:  "success",
            message: `sso generated successfully for ${filename}`,
            data:    downloadToken.toJSON(),
        });
    }
    catch(error) {
        winstonLogger.error(error)
        return res.status(500).json({
            status:  "error",
            message: "something went wrong, please try again"
        })
    } 
}