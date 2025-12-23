// crm-service/src/routes/lead.route.js
const express = require('express');
const router = express.Router();
const crmController = require('../controllers/CrmController');

// Lead routes
router.post('/crm-leads', crmController.handleLead);

module.exports = router;