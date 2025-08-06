import { Router } from 'express';
import {
    generateOfferLetter,
    generateLandOwnershipConfirmation,
    generateLandOwnershipConfirmationNoGVH,
    generateLandSaleAgreement
} from '../controllers/GenerateDocumentController.js';

import { authenticatedMiddleware } from '../middlewares/index.js';

const router = Router()

router.use(authenticatedMiddleware)

router.post('/offer-letter', generateOfferLetter)
router.post('/land-ownership-confirmation', generateLandOwnershipConfirmation)
router.post('/land-ownership-confirmation-no-gvh', generateLandOwnershipConfirmationNoGVH)
router.post('/land-sale-agreement', generateLandSaleAgreement)


const GenerateDocumentsRouter = router;
export default GenerateDocumentsRouter;