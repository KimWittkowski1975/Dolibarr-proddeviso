-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>

CREATE TABLE llx_proddeviso_change_phase (
	rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
	entity INTEGER DEFAULT 1 NOT NULL,
	fk_change_request INTEGER NOT NULL,
	phase_name VARCHAR(255) NOT NULL,
	phase_order INTEGER NOT NULL,
	status INTEGER DEFAULT 0,
	fk_user_assigned INTEGER NULL,
	start_date DATETIME NULL,
	completed_date DATETIME NULL,
	comments TEXT,
	date_creation DATETIME NOT NULL,
	tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE llx_proddeviso_change_phase ADD INDEX idx_proddeviso_change_phase_fk_change_request (fk_change_request);
ALTER TABLE llx_proddeviso_change_phase ADD INDEX idx_proddeviso_change_phase_status (status);

ALTER TABLE llx_proddeviso_change_phase ADD CONSTRAINT llx_proddeviso_change_phase_fk_change_request FOREIGN KEY (fk_change_request) REFERENCES llx_proddeviso_change_request(rowid);
ALTER TABLE llx_proddeviso_change_phase ADD CONSTRAINT llx_proddeviso_change_phase_fk_user_assigned FOREIGN KEY (fk_user_assigned) REFERENCES llx_user(rowid);
