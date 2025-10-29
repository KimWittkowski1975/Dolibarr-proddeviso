-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- Indexes for dev_task

ALTER TABLE llx_proddeviso_dev_task ADD INDEX idx_proddeviso_dev_task_rowid (rowid);
ALTER TABLE llx_proddeviso_dev_task ADD INDEX idx_proddeviso_dev_task_fk_project (fk_project);
ALTER TABLE llx_proddeviso_dev_task ADD INDEX idx_proddeviso_dev_task_fk_phase (fk_phase);
ALTER TABLE llx_proddeviso_dev_task ADD INDEX idx_proddeviso_dev_task_status (status);
ALTER TABLE llx_proddeviso_dev_task ADD INDEX idx_proddeviso_dev_task_fk_user_assigned (fk_user_assigned);
ALTER TABLE llx_proddeviso_dev_task ADD CONSTRAINT llx_proddeviso_dev_task_fk_project FOREIGN KEY (fk_project) REFERENCES llx_proddeviso_dev_project(rowid);
ALTER TABLE llx_proddeviso_dev_task ADD CONSTRAINT llx_proddeviso_dev_task_fk_phase FOREIGN KEY (fk_phase) REFERENCES llx_proddeviso_dev_phase(rowid);
