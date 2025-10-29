-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>

ALTER TABLE llx_proddeviso_change_request ADD INDEX idx_proddeviso_change_request_rowid (rowid);
ALTER TABLE llx_proddeviso_change_request ADD INDEX idx_proddeviso_change_request_ref (ref);
ALTER TABLE llx_proddeviso_change_request ADD INDEX idx_proddeviso_change_request_entity (entity);
ALTER TABLE llx_proddeviso_change_request ADD INDEX idx_proddeviso_change_request_status (status);
ALTER TABLE llx_proddeviso_change_request ADD INDEX idx_proddeviso_change_request_fk_product (fk_product);
ALTER TABLE llx_proddeviso_change_request ADD INDEX idx_proddeviso_change_request_fk_user_requester (fk_user_requester);

ALTER TABLE llx_proddeviso_change_request ADD UNIQUE INDEX uk_proddeviso_change_request_ref (ref, entity);

ALTER TABLE llx_proddeviso_change_request ADD CONSTRAINT llx_proddeviso_change_request_fk_user_creat FOREIGN KEY (fk_user_creat) REFERENCES llx_user(rowid);
ALTER TABLE llx_proddeviso_change_request ADD CONSTRAINT llx_proddeviso_change_request_fk_user_requester FOREIGN KEY (fk_user_requester) REFERENCES llx_user(rowid);
