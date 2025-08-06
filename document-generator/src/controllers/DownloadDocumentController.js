import config from "../config/index.js";
import { winstonLogger } from "../logger/index.js";

export const downloadDocument = async (req, res) => {
    try {
        const filename            = req.query?.filename || null;
        const tmpStorageDirectory = `${config.tmpStorageDirectory}/${filename}`;
        
        return res.download(tmpStorageDirectory, function (error) {
            if(error != undefined) { 
                winstonLogger.error(error)
                winstonLogger.error(`File download failed :: ${filename}`)
                return res.status(500).json({
                    status: "error",
                    message: "download failed",
                });
            }
        });
    } catch (error) {
        winstonLogger.error(error)
        return res.status(500).json({
            status: "error",
            message: "download failed",
        });
    }
}