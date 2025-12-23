// crm-service/src/app.js
const express = require('express');
const cors = require('cors');
const bodyParser = require('body-parser');
const leadRoutes = require('./routes/LeadRoutes');

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(cors());
app.use(bodyParser.json());

// Routes
app.use('/api', leadRoutes);

// Start server
app.listen(PORT, () => {
    console.log(`CRM Service running on port ${PORT}`);
});

module.exports = app;