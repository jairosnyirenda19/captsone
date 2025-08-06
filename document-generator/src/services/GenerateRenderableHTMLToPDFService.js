import PuppeteerHTMLPDF from 'puppeteer-html-pdf';
import config from '../config/index.js';
import { generateRandomString } from '../utilities/index.js';

/**
 * Generates a PDF document from a rendered HTML template and saves it to the file system.
 *
 * @param {Object} options - The options object for generating the PDF.
 * @param {Object} options.response - The Express response object.
 * @param {string} options.template - The name of the HTML template to render.
 * @param {string} options.name - The base name of the generated PDF file.
 * @param {Object} [options.data={}] - The data object to pass to the HTML template.
 * @returns {Promise<{ filename: string, tmpStorageDirectory: string }>} - An object containing the generated PDF file name and storage directory.
 */
export const generateRenderableHTMLToPDF = async ({
    response,
    template,
    name,
    data = {},
    }) => {
    let renderedHTML = "";
    data["letterHeadURL"] = config.host + "/letter-head.jpg";
    data["signature"]     = config.host + "/signature.png";
    response.render(`pdf/${template}`, data, (err, html) => {
        renderedHTML = html;
    });

    const filename = name + "-" + generateRandomString(12) + ".pdf";
    const tmpStorageDirectory = `${config.tmpStorageDirectory}/${filename}`;

    const htmlPDF = new PuppeteerHTMLPDF();
    htmlPDF.setOptions({ format: "A4" });

    const pdfBuffer = await htmlPDF.create(renderedHTML);
    htmlPDF.writeFile(pdfBuffer, tmpStorageDirectory);
    return {
        filename,
        tmpStorageDirectory,
    };
}; 