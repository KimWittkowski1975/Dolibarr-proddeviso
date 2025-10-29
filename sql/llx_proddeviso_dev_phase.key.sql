-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- Indexes for dev_phase

ALTER TABLE llx_proddeviso_dev_phase ADD INDEX idx_proddeviso_dev_phase_rowid (rowid);
ALTER TABLE llx_proddeviso_dev_phase ADD INDEX idx_proddeviso_dev_phase_phase_code (phase_code);
ALTER TABLE llx_proddeviso_dev_phase ADD INDEX idx_proddeviso_dev_phase_phase_order (phase_order);
