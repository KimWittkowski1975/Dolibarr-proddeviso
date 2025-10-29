-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- ISO 13485:7.3 Development Phases Pre-populated Data

-- Insert 7 ISO 13485 Development Phases
INSERT INTO llx_proddeviso_dev_phase (entity, phase_code, phase_name, phase_order, description, iso_reference, is_active, date_creation) VALUES
(1, 'PLANNING', 'Design & Development Planning', 1, 'Project initiation, resource planning, risk management plan setup, development schedule', 'ISO 13485:7.3.2', 1, NOW()),
(1, 'INPUT', 'Design Input', 2, 'Requirements specification, regulatory requirements identification, user requirements documentation', 'ISO 13485:7.3.3', 1, NOW()),
(1, 'OUTPUT', 'Design Output', 3, 'Technical specifications, manufacturing instructions, acceptance criteria definition', 'ISO 13485:7.3.4', 1, NOW()),
(1, 'REVIEW', 'Design Review', 4, 'Design review meetings, systematic evaluation, document review', 'ISO 13485:7.3.5', 1, NOW()),
(1, 'VERIFICATION', 'Design Verification', 5, 'Test protocol creation, verification testing, test report documentation', 'ISO 13485:7.3.6', 1, NOW()),
(1, 'VALIDATION', 'Design Validation', 6, 'Usability testing, clinical evaluation (if applicable), performance validation', 'ISO 13485:7.3.7', 1, NOW()),
(1, 'TRANSFER', 'Design Transfer', 7, 'Production release, training documentation, process validation', 'ISO 13485:7.3.8', 1, NOW());
