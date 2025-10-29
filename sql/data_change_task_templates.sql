-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- Pre-populated Change Management Task Templates (ISO 13485:7.3.9 compliant)
-- Comprehensive task set: 64 tasks total (8 tasks per phase × 8 phases)

-- Phase 1: Change Submission (8 tasks)
INSERT INTO llx_proddeviso_change_task_template (entity, phase_name, task_order, task_name, description, is_active, date_creation) VALUES
(1, 'Change Submission', 1, 'Complete Change Request Form', 'Fill out all required fields including justification and priority', 1, NOW()),
(1, 'Change Submission', 2, 'Define Change Rationale', 'Document detailed reasons and business case for the change', 1, NOW()),
(1, 'Change Submission', 3, 'Identify Affected Products', 'List all products, devices, or processes impacted', 1, NOW()),
(1, 'Change Submission', 4, 'Attach Supporting Documentation', 'Upload relevant documents, drawings, or specifications', 1, NOW()),
(1, 'Change Submission', 5, 'Estimate Resources Required', 'Provide initial estimate of time, cost, and personnel needed', 1, NOW()),
(1, 'Change Submission', 6, 'Assess Customer Impact', 'Evaluate how change affects end users or customers', 1, NOW()),
(1, 'Change Submission', 7, 'Link to Related Changes', 'Reference any related change requests or CAPAs', 1, NOW()),
(1, 'Change Submission', 8, 'Submit for Initial Review', 'Submit completed change request to Quality Manager', 1, NOW());

-- Phase 2: Initial Review (8 tasks)
INSERT INTO llx_proddeviso_change_task_template (entity, phase_name, task_order, task_name, description, is_active, date_creation) VALUES
(1, 'Initial Review', 1, 'Verify Completeness', 'Check if all required information is provided', 1, NOW()),
(1, 'Initial Review', 2, 'Assess Urgency', 'Evaluate priority level and timeline requirements', 1, NOW()),
(1, 'Initial Review', 3, 'Categorize Change', 'Classify change type (Design, Process, Documentation, etc.)', 1, NOW()),
(1, 'Initial Review', 4, 'Determine Change Level', 'Assess if change is major, minor, or administrative', 1, NOW()),
(1, 'Initial Review', 5, 'Check Regulatory Requirements', 'Identify any regulatory notification or approval needs', 1, NOW()),
(1, 'Initial Review', 6, 'Validate Business Justification', 'Review and confirm rationale is sound', 1, NOW()),
(1, 'Initial Review', 7, 'Assign Impact Assessor', 'Designate qualified person for detailed analysis', 1, NOW()),
(1, 'Initial Review', 8, 'Forward to Impact Assessment', 'Transfer to next phase with complete records', 1, NOW());

-- Phase 3: Impact Assessment (8 tasks)
INSERT INTO llx_proddeviso_change_task_template (entity, phase_name, task_order, task_name, description, is_active, date_creation) VALUES
(1, 'Impact Assessment', 1, 'Conduct Risk Evaluation', 'Analyze potential risks and hazards of proposed change', 1, NOW()),
(1, 'Impact Assessment', 2, 'Identify Affected Documents', 'List all documents requiring updates (specs, procedures, etc.)', 1, NOW()),
(1, 'Impact Assessment', 3, 'Evaluate Regulatory Impact', 'Determine if regulatory notification/approval is needed', 1, NOW()),
(1, 'Impact Assessment', 4, 'Assess Manufacturing Impact', 'Evaluate effects on production processes and equipment', 1, NOW()),
(1, 'Impact Assessment', 5, 'Analyze Supply Chain Effects', 'Consider impacts on suppliers, materials, and inventory', 1, NOW()),
(1, 'Impact Assessment', 6, 'Evaluate Validation Requirements', 'Determine if revalidation or new validation is needed', 1, NOW()),
(1, 'Impact Assessment', 7, 'Identify Required Departments', 'Select which departments must review this change', 1, NOW()),
(1, 'Impact Assessment', 8, 'Complete Impact Assessment Report', 'Document all findings and recommendations', 1, NOW());

-- Phase 4: Department Reviews (8 tasks)
INSERT INTO llx_proddeviso_change_task_template (entity, phase_name, task_order, task_name, description, is_active, date_creation) VALUES
(1, 'Department Reviews', 1, 'Review Change Request Details', 'Evaluate change from department perspective', 1, NOW()),
(1, 'Department Reviews', 2, 'Assess Technical Feasibility', 'Determine if change is technically achievable', 1, NOW()),
(1, 'Department Reviews', 3, 'Evaluate Resource Availability', 'Check if required resources are available', 1, NOW()),
(1, 'Department Reviews', 4, 'Identify Department-Specific Risks', 'Document risks specific to department area', 1, NOW()),
(1, 'Department Reviews', 5, 'Provide Technical Feedback', 'Document concerns, recommendations, or required modifications', 1, NOW()),
(1, 'Department Reviews', 6, 'Estimate Department Impact', 'Quantify time and cost for department involvement', 1, NOW()),
(1, 'Department Reviews', 7, 'Recommend Alternatives', 'Suggest alternative approaches if applicable', 1, NOW()),
(1, 'Department Reviews', 8, 'Submit Review Decision', 'Approve, reject, or request additional information', 1, NOW());

-- Phase 5: CCB Decision (8 tasks)
INSERT INTO llx_proddeviso_change_task_template (entity, phase_name, task_order, task_name, description, is_active, date_creation) VALUES
(1, 'CCB Decision', 1, 'Schedule CCB Meeting', 'Organize Change Control Board meeting with key stakeholders', 1, NOW()),
(1, 'CCB Decision', 2, 'Prepare Meeting Materials', 'Compile all documentation and reviews for CCB members', 1, NOW()),
(1, 'CCB Decision', 3, 'Present Change Request', 'Present change proposal and impact assessment to CCB', 1, NOW()),
(1, 'CCB Decision', 4, 'Review All Department Feedback', 'Consolidate and discuss all review comments', 1, NOW()),
(1, 'CCB Decision', 5, 'Discuss Risk-Benefit Analysis', 'Evaluate if benefits outweigh risks and costs', 1, NOW()),
(1, 'CCB Decision', 6, 'Address Open Questions', 'Resolve any concerns or gaps in information', 1, NOW()),
(1, 'CCB Decision', 7, 'Make Final Decision', 'Approve, reject, or put change on hold', 1, NOW()),
(1, 'CCB Decision', 8, 'Document Decision Rationale', 'Record justification and any conditions for approval', 1, NOW());

-- Phase 6: Implementation (8 tasks)
INSERT INTO llx_proddeviso_change_task_template (entity, phase_name, task_order, task_name, description, is_active, date_creation) VALUES
(1, 'Implementation', 1, 'Create Implementation Plan', 'Define detailed steps, timeline, and responsible persons', 1, NOW()),
(1, 'Implementation', 2, 'Obtain Required Resources', 'Secure necessary materials, equipment, and personnel', 1, NOW()),
(1, 'Implementation', 3, 'Execute Design Changes', 'Implement approved changes to products, processes, or documents', 1, NOW()),
(1, 'Implementation', 4, 'Update All Documentation', 'Revise specifications, procedures, work instructions, etc.', 1, NOW()),
(1, 'Implementation', 5, 'Modify Manufacturing Processes', 'Update production methods and controls as needed', 1, NOW()),
(1, 'Implementation', 6, 'Conduct Training', 'Train affected personnel on implemented changes', 1, NOW()),
(1, 'Implementation', 7, 'Update Risk Management File', 'Document changes in risk analysis and risk management file', 1, NOW()),
(1, 'Implementation', 8, 'Notify Affected Parties', 'Inform customers, suppliers, or regulatory bodies as required', 1, NOW());

-- Phase 7: Verification (8 tasks)
INSERT INTO llx_proddeviso_change_task_template (entity, phase_name, task_order, task_name, description, is_active, date_creation) VALUES
(1, 'Verification', 1, 'Verify Implementation Completeness', 'Confirm all planned changes have been implemented', 1, NOW()),
(1, 'Verification', 2, 'Execute Verification Testing', 'Test that changes function as intended', 1, NOW()),
(1, 'Verification', 3, 'Review Updated Documentation', 'Verify all documents are current and accurate', 1, NOW()),
(1, 'Verification', 4, 'Confirm Training Completion', 'Verify all affected personnel have been trained', 1, NOW()),
(1, 'Verification', 5, 'Validate Process Changes', 'Perform validation activities for process modifications', 1, NOW()),
(1, 'Verification', 6, 'Verify Regulatory Compliance', 'Confirm change meets all regulatory requirements', 1, NOW()),
(1, 'Verification', 7, 'Conduct Post-Change Review', 'Evaluate effectiveness of implemented change', 1, NOW()),
(1, 'Verification', 8, 'Document Verification Results', 'Record all verification activities and outcomes', 1, NOW());

-- Phase 8: Closure (8 tasks)
INSERT INTO llx_proddeviso_change_task_template (entity, phase_name, task_order, task_name, description, is_active, date_creation) VALUES
(1, 'Closure', 1, 'Complete Final Review', 'Perform comprehensive review of entire change process', 1, NOW()),
(1, 'Closure', 2, 'Obtain Final Approval', 'Get sign-off from Quality Manager or Management Representative', 1, NOW()),
(1, 'Closure', 3, 'Update Change Status', 'Mark change as completed in tracking system', 1, NOW()),
(1, 'Closure', 4, 'Archive All Records', 'File complete change history in document management system', 1, NOW()),
(1, 'Closure', 5, 'Update Design History File', 'Add change records to DHF if applicable', 1, NOW()),
(1, 'Closure', 6, 'Document Lessons Learned', 'Capture insights for process improvement', 1, NOW()),
(1, 'Closure', 7, 'Communicate Closure', 'Notify all stakeholders that change is complete', 1, NOW()),
(1, 'Closure', 8, 'Update Metrics and KPIs', 'Record change data for quality metrics reporting', 1, NOW());
