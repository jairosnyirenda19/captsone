import { Router } from 'express';
import { downloadDocument } from '../controllers/DownloadDocumentController.js';
import { SSOMiddleware } from '../middlewares/index.js';

const router = Router()

router.use(SSOMiddleware)

router.get('/', downloadDocument)

const DownloadDocumentRouter = router;
export default DownloadDocumentRouter;