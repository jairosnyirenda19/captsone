import { Router } from 'express';
import GenerateDocumentsRouter from './generate.documents.js';
import GenerateSSORouter from './generate.sso.js';
import DownloadDocumentRouter from './download.documents.js';

const router = Router();

router.use('/sso', GenerateSSORouter);
router.use('/generate', GenerateDocumentsRouter);
router.use('/download', DownloadDocumentRouter);

router.get('/health-check', (req, res) => res.status(200).send({
    status: "success",
    message: "HTML to PDF utility OK",
    version: 'V1'
  })
);

router.get('/', async (req, res) => {    
  res.send({version: 'V1'});
});

export default router;