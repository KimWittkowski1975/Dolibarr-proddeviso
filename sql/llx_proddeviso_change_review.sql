-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>

CREATE TABLE llx_proddeviso_change_review (
	rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
	entity INTEGER DEFAULT 1 NOT NULL,
	fk_change_request INTEGER NOT NULL,
	department_name VARCHAR(100) NOT NULL,
	fk_user_reviewer INTEGER NULL,
	external_reviewer_name VARCHAR(255) NULL,
	external_reviewer_email VARCHAR(255) NULL,
	review_status INTEGER DEFAULT 0,
	comments TEXT,
	review_date DATETIME NULL,
	fk_user_signature INTEGER NULL,
	signature_date DATETIME NULL,
	date_creation DATETIME NOT NULL,
	tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE llx_proddeviso_change_review ADD INDEX idx_proddeviso_change_review_fk_change_request (fk_change_request);
ALTER TABLE llx_proddeviso_change_review ADD INDEX idx_proddeviso_change_review_status (review_status);
ALTER TABLE llx_proddeviso_change_review ADD INDEX idx_proddeviso_change_review_department (department_name);

ALTER TABLE llx_proddeviso_change_review ADD CONSTRAINT llx_proddeviso_change_review_fk_change_request FOREIGN KEY (fk_change_request) REFERENCES llx_proddeviso_change_request(rowid);
ALTER TABLE llx_proddeviso_change_review ADD CONSTRAINT llx_proddeviso_change_review_fk_user_reviewer FOREIGN KEY (fk_user_reviewer) REFERENCES llx_user(rowid);
ALTER TABLE llx_proddeviso_change_review ADD CONSTRAINT llx_proddeviso_change_review_fk_user_signature FOREIGN KEY (fk_user_signature) REFERENCES llx_user(rowid);
