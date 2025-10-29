-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- Pre-populated Development Task Templates (ISO 13485:7.3 compliant)
-- 8 tasks per phase x 7 phases = 56 tasks total

-- Phase 1: Design & Development Planning (8 tasks)
INSERT INTO llx_proddeviso_dev_task_template (entity, fk_phase, task_order, task_name, description, is_active, date_creation) VALUES
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'PLANNING' LIMIT 1), 1, 'Create Project Charter', 'Define project scope, objectives, and stakeholders', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'PLANNING' LIMIT 1), 2, 'Identify Required Resources', 'Define human resources, equipment, and materials needed', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'PLANNING' LIMIT 1), 3, 'Create Risk Management Plan', 'Establish risk management approach per ISO 14971', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'PLANNING' LIMIT 1), 4, 'Define Development Schedule', 'Create project timeline with milestones and deliverables', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'PLANNING' LIMIT 1), 5, 'Establish Quality Objectives', 'Define measurable quality goals for the development project', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'PLANNING' LIMIT 1), 6, 'Define Document Structure', 'Establish documentation hierarchy and naming conventions', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'PLANNING' LIMIT 1), 7, 'Create Communication Plan', 'Define communication channels and reporting structure', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'PLANNING' LIMIT 1), 8, 'Review and Approve Planning Documentation', 'Management review and approval of planning phase documents', 1, NOW());

-- Phase 2: Design Input (8 tasks)
INSERT INTO llx_proddeviso_dev_task_template (entity, fk_phase, task_order, task_name, description, is_active, date_creation) VALUES
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'INPUT' LIMIT 1), 1, 'Document User Requirements', 'Collect and document end-user needs and requirements', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'INPUT' LIMIT 1), 2, 'Identify Regulatory Requirements', 'Determine applicable standards and regulations (FDA, CE, etc.)', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'INPUT' LIMIT 1), 3, 'Define System Requirements', 'Create detailed technical requirements specification', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'INPUT' LIMIT 1), 4, 'Document Performance Requirements', 'Specify measurable performance criteria and limits', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'INPUT' LIMIT 1), 5, 'Define Environmental Requirements', 'Document storage, transport, and operational environment conditions', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'INPUT' LIMIT 1), 6, 'Identify Interface Requirements', 'Define interactions with other systems and components', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'INPUT' LIMIT 1), 7, 'Conduct Risk Analysis on Inputs', 'Identify potential hazards related to design inputs', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'INPUT' LIMIT 1), 8, 'Review and Approve Design Inputs', 'Formal review and approval of all input documentation', 1, NOW());

-- Phase 3: Design Output (8 tasks)
INSERT INTO llx_proddeviso_dev_task_template (entity, fk_phase, task_order, task_name, description, is_active, date_creation) VALUES
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'OUTPUT' LIMIT 1), 1, 'Create Technical Specifications', 'Develop detailed design specifications and drawings', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'OUTPUT' LIMIT 1), 2, 'Develop Manufacturing Instructions', 'Create work instructions, assembly procedures, and process controls', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'OUTPUT' LIMIT 1), 3, 'Design Software Architecture', 'Create software design documentation if applicable', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'OUTPUT' LIMIT 1), 4, 'Create Material Specifications', 'Define materials, suppliers, and acceptance criteria', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'OUTPUT' LIMIT 1), 5, 'Define Acceptance Criteria', 'Establish measurable criteria for design verification and validation', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'OUTPUT' LIMIT 1), 6, 'Develop Labeling Requirements', 'Create labels, IFU, and packaging documentation', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'OUTPUT' LIMIT 1), 7, 'Update Risk Management File', 'Document risk control measures in design outputs', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'OUTPUT' LIMIT 1), 8, 'Review Design Outputs', 'Verify outputs meet design inputs and regulatory requirements', 1, NOW());

-- Phase 4: Design Review (8 tasks)
INSERT INTO llx_proddeviso_dev_task_template (entity, fk_phase, task_order, task_name, description, is_active, date_creation) VALUES
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'REVIEW' LIMIT 1), 1, 'Prepare Review Documentation', 'Compile all relevant documents for design review', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'REVIEW' LIMIT 1), 2, 'Schedule Design Review Meeting', 'Organize formal design review with relevant stakeholders', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'REVIEW' LIMIT 1), 3, 'Conduct Systematic Evaluation', 'Evaluate design against requirements and identify issues', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'REVIEW' LIMIT 1), 4, 'Review Risk Analysis', 'Evaluate risk management activities and residual risks', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'REVIEW' LIMIT 1), 5, 'Assess Regulatory Compliance', 'Verify compliance with applicable regulations and standards', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'REVIEW' LIMIT 1), 6, 'Document Review Findings', 'Record all observations, concerns, and action items', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'REVIEW' LIMIT 1), 7, 'Address Action Items', 'Resolve all issues identified during design review', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'REVIEW' LIMIT 1), 8, 'Approve Design Review', 'Obtain formal approval from design review board', 1, NOW());

-- Phase 5: Design Verification (8 tasks)
INSERT INTO llx_proddeviso_dev_task_template (entity, fk_phase, task_order, task_name, description, is_active, date_creation) VALUES
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VERIFICATION' LIMIT 1), 1, 'Create Verification Test Protocols', 'Develop detailed test protocols based on acceptance criteria', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VERIFICATION' LIMIT 1), 2, 'Prepare Test Equipment', 'Calibrate and qualify all test equipment and instruments', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VERIFICATION' LIMIT 1), 3, 'Execute Verification Tests', 'Perform all planned verification activities and testing', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VERIFICATION' LIMIT 1), 4, 'Perform Software Verification', 'Execute software testing and code reviews if applicable', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VERIFICATION' LIMIT 1), 5, 'Document Test Results', 'Record all test data, observations, and deviations', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VERIFICATION' LIMIT 1), 6, 'Analyze Verification Data', 'Evaluate if design outputs meet design inputs', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VERIFICATION' LIMIT 1), 7, 'Address Non-Conformances', 'Investigate and resolve any failed tests or deviations', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VERIFICATION' LIMIT 1), 8, 'Review Verification Records', 'Formal review and approval of verification documentation', 1, NOW());

-- Phase 6: Design Validation (8 tasks)
INSERT INTO llx_proddeviso_dev_task_template (entity, fk_phase, task_order, task_name, description, is_active, date_creation) VALUES
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VALIDATION' LIMIT 1), 1, 'Create Validation Test Protocols', 'Develop protocols to validate device meets user needs', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VALIDATION' LIMIT 1), 2, 'Conduct Usability Testing', 'Perform human factors and usability engineering studies', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VALIDATION' LIMIT 1), 3, 'Perform Clinical Evaluation', 'Conduct clinical evaluation or clinical investigation if required', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VALIDATION' LIMIT 1), 4, 'Execute Performance Validation', 'Validate device performance under actual or simulated use conditions', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VALIDATION' LIMIT 1), 5, 'Conduct Field Testing', 'Perform real-world testing with representative users', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VALIDATION' LIMIT 1), 6, 'Validate Packaging and Labeling', 'Verify packaging protects product and labels are clear', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VALIDATION' LIMIT 1), 7, 'Analyze Validation Results', 'Evaluate if device meets intended use and user needs', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'VALIDATION' LIMIT 1), 8, 'Review Validation Records', 'Formal review and approval of validation documentation', 1, NOW());

-- Phase 7: Design Transfer (8 tasks)
INSERT INTO llx_proddeviso_dev_task_template (entity, fk_phase, task_order, task_name, description, is_active, date_creation) VALUES
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'TRANSFER' LIMIT 1), 1, 'Prepare Production Documentation', 'Finalize all manufacturing and quality control documentation', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'TRANSFER' LIMIT 1), 2, 'Create Training Materials', 'Develop training programs for production and quality personnel', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'TRANSFER' LIMIT 1), 3, 'Execute Process Validation', 'Validate manufacturing processes meet specifications', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'TRANSFER' LIMIT 1), 4, 'Establish Production Controls', 'Implement process controls and monitoring systems', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'TRANSFER' LIMIT 1), 5, 'Verify Measurement Systems', 'Validate all measurement and test equipment', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'TRANSFER' LIMIT 1), 6, 'Conduct First Article Inspection', 'Perform detailed inspection of first production units', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'TRANSFER' LIMIT 1), 7, 'Complete Design History File', 'Compile complete DHF with all design and development records', 1, NOW()),
(1, (SELECT rowid FROM llx_proddeviso_dev_phase WHERE phase_code = 'TRANSFER' LIMIT 1), 8, 'Approve Production Release', 'Final approval for transfer to full-scale production', 1, NOW());
