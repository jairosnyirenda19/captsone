import _ from "lodash";
import config from "../config/index.js";

const authenticatedMiddleware = (req, res, next) => {
    const apiKey = _.get(req.headers, "x-utility-api-key");

    if (!apiKey || apiKey !== config.apiKey) {
        return res.status(401).json({
            status: "error",
            message: "unauthenticated",
        });
    }
    return next();
};

export default authenticatedMiddleware;