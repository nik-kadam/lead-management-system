
exports.handleLead = async (req, res) => {
    try {
        const leadData = req.body;
        
        // Processing delay
        await new Promise(resolve => setTimeout(resolve, 1000));
        
        // Randomly determine success or failure (80% success rate)
        const isSuccess = Math.random() < 0.8;
        
        if (isSuccess) {
            const crmLeadId = `CRM-${Date.now()}-${Math.floor(Math.random() * 1000)}`;
            
            res.status(200).json({
                status: 'success',
                crm_lead_id: crmLeadId,
                message: 'Lead pushed successfully',
                data: leadData
            });
        } else {
            res.status(500).json({
                status: 'failed',
                message: 'Failed to process lead in CRM',
                error: 'CRM service unavailable'
            });
        }
    } catch (error) {
        console.error('Error processing lead:', error);
        res.status(500).json({
            status: 'error',
            message: 'Internal server error',
            error: error.message
        });
    }
};