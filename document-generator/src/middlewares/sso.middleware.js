import DownloadToken from "../database/models/download.token.js";

const SSOMiddleware = async (req, res, next) => {
    const token     = req.query?.sso      || null;
    const filename  = req.query?.filename || null;
    const ipAddress = req?.ip || null;

    const downloadToken = await DownloadToken.findOne({
        where: { token, filename, ipAddress }
    })

    if(downloadToken === null) {
        return res.status(401).json({
            status: "error",
            message: "unauthenticated",
        });
    }

    const expiresAt        = new Date(downloadToken.expiresAt);
    const currentTimestamp = new Date();

    if(downloadToken.isUsed) {
        return res.status(401).json({
            status: "error",
            message: "token is used",
        })
    }

    if(currentTimestamp > expiresAt) {
        return res.status(401).json({
            status: "error",
            message: "token expired",
        })
    }

    await downloadToken.update({
        requestCount: downloadToken.requestCount + 1
    })

    if(downloadToken.requestCount >= 2) {
        await downloadToken.update({
            isUsed: true
        })
    }

    return next();
};

export default SSOMiddleware;