-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>

CREATE TABLE llx_proddeviso_change_impact (
	rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
	entity INTEGER DEFAULT 1 NOT NULL,
	fk_change_request INTEGER NOT NULL,
	impact_area VARCHAR(100) NOT NULL,
	risk_level INTEGER DEFAULT 2,
	description TEXT,
	mitigation TEXT,
	date_creation DATETIME NOT NULL,
	tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE llx_proddeviso_change_impact ADD INDEX idx_proddeviso_change_impact_fk_change_request (fk_change_request);
ALTER TABLE llx_proddeviso_change_impact ADD INDEX idx_proddeviso_change_impact_area (impact_area);
ALTER TABLE llx_proddeviso_change_impact ADD INDEX idx_proddeviso_change_impact_risk_level (risk_level);

ALTER TABLE llx_proddeviso_change_impact ADD CONSTRAINT llx_proddeviso_change_impact_fk_change_request FOREIGN KEY (fk_change_request) REFERENCES llx_proddeviso_change_request(rowid);
