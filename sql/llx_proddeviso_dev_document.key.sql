-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- Indexes for dev_document

ALTER TABLE llx_proddeviso_dev_document ADD INDEX idx_proddeviso_dev_document_rowid (rowid);
ALTER TABLE llx_proddeviso_dev_document ADD INDEX idx_proddeviso_dev_document_fk_task (fk_task);
ALTER TABLE llx_proddeviso_dev_document ADD CONSTRAINT llx_proddeviso_dev_document_fk_task FOREIGN KEY (fk_task) REFERENCES llx_proddeviso_dev_task(rowid);
