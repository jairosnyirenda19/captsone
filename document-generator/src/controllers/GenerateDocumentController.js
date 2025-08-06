'use strict'

import winstonLogger from '../logger/winstonLogger.js';
import { createDownloadToken, generateRenderableHTMLToPDF } from '../services/index.js';

/**
 * Generates an offer letter PDF document and returns the filename.
 *
 * @param {Object} req - The Express request object.
 * @param {Object} res - The Express response object.
 * @returns {Promise<void>} - A Promise that resolves when the PDF is generated and the response is sent.
 */
export const generateOfferLetter = async (req, res) => {
    try {
        const offerLetterData = req.body;
        const { filename } = await generateRenderableHTMLToPDF({
            response: res,
            template: "offer-letter",
            name: "offer-letter",
            data: offerLetterData,
        });

        const downloadToken = await createDownloadToken(filename, req.ip);

        return res.status(201).json({
            status: "success",
            message: "offer letter generated successfully",
            data: {
                filename: filename,
                ...downloadToken.toJSON()
            },
        });
    } catch (error) {
        winstonLogger.error(error)
        return res.status(500).json({
            status: "error",
            message: "something went wrong, please try again",
            error: error,
        });
    }
};

/**
 * Generates a land ownership confirmation document and returns the filename.
 *
 * @param {Object} req - The Express request object.
 * @param {Object} res - The Express response object.
 * @returns {Promise<void>} - A Promise that resolves when the response is sent.
 */
export const generateLandOwnershipConfirmation = async (req, res) => {
    try {
        const landOwnershipConfirmationData = req.body;
        const { filename } = await generateRenderableHTMLToPDF({
            response: res,
            template: "land-ownership-confirmation",
            name: "land-ownership-confirmation",
            data: landOwnershipConfirmationData,
        });

        const downloadToken = await createDownloadToken(filename, req.ip);

        return res.status(201).json({
            status: "success",
            message: "land ownership confirmation generated successfully",
            data: {
                filename: filename,
                ...downloadToken.toJSON()
            },
        });
    } catch (error) {
        winstonLogger.error(error)
        return res.status(500).json({
            status: "error",
            message: "something went wrong, please try again",
            error: error,
        });
    }
};


/**
 * Generates a land ownership confirmation document without GVH and returns the filename.
 *
 * @param {Object} req - The Express request object.
 * @param {Object} res - The Express response object.
 * @returns {Promise<void>} - A Promise that resolves when the response is sent.
 */
export const generateLandOwnershipConfirmationNoGVH = async (req, res) => {
    try {
        const landOwnershipConfirmationData = req.body;
        const { filename } = await generateRenderableHTMLToPDF({
            response: res,
            template: "land-ownership-confirmation-no-gvh",
            name: "land-ownership-confirmation",
            data: landOwnershipConfirmationData,
        });

        const downloadToken = await createDownloadToken(filename, req.ip);

        return res.status(201).json({
            status: "success",
            message: "land ownership confirmation generated successfully",
            data: {
                filename: filename,
                ...downloadToken.toJSON()
            },
        });
    } catch (error) {
        winstonLogger.error(error)
        return res.status(500).json({
            status: "error",
            message: "something went wrong, please try again",
            error: error,
        });
    }
};

/**
 * Generates a land sale agreement document and returns the filename.
 *
 * @param {Object} req - The Express request object.
 * @param {Object} res - The Express response object.
 * @returns {Promise<void>} - A Promise that resolves when the response is sent.
 */
export const generateLandSaleAgreement = async (req, res) => {
    try {
        const data = {};
        const { filename } = await generateRenderableHTMLToPDF({
            response: res,
            template: "land-sale-agreement",
            name: "land-sale-agreement",
            data: data,
        });

        const downloadToken = await createDownloadToken(filename, req.ip);

        return res.status(201).json({
            status: "success",
            message: "land sale agreement generated successfully",
            data: {
                filename: filename,
                ...downloadToken.toJSON()
            },
        });
    } catch (error) {
        winstonLogger.error(error)
        return res.status(500).json({
            status: "error",
            message: "something went wrong, please try again",
            error: error,
        });
    }
}

