import { Router } from 'express';
import { generateSSO } from '../controllers/GenerateSSOController.js';
import { authenticatedMiddleware } from '../middlewares/index.js';

const router = Router()

router.use(authenticatedMiddleware)

router.post('/generate', generateSSO)

const GenerateSSORouter = router;
export default GenerateSSORouter;