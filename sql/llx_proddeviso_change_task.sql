-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.
--
-- Change Management Task Instances
-- Actual tasks for a specific change request

CREATE TABLE llx_proddeviso_change_task (
	rowid INTEGER AUTO_INCREMENT PRIMARY KEY NOT NULL,
	entity INTEGER DEFAULT 1 NOT NULL,
	fk_change_request INTEGER NOT NULL,
	fk_change_phase INTEGER NOT NULL,
	task_order INTEGER,
	task_name VARCHAR(255) NOT NULL,
	description TEXT,
	fk_user_assigned INTEGER DEFAULT NULL,
	external_user_name VARCHAR(255) DEFAULT NULL,
	external_user_email VARCHAR(255) DEFAULT NULL,
	status INTEGER DEFAULT 0 NOT NULL,
	progress_percent INTEGER DEFAULT 0,
	due_date DATE,
	started_date DATETIME DEFAULT NULL,
	completed_date DATETIME DEFAULT NULL,
	note_processing TEXT,
	note_public TEXT,
	note_private TEXT,
	date_creation DATETIME NOT NULL,
	tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	fk_user_creat INTEGER,
	fk_user_modif INTEGER
) ENGINE=innodb DEFAULT CHARSET=utf8;

ALTER TABLE llx_proddeviso_change_task ADD INDEX idx_proddeviso_change_task_fk_change_request (fk_change_request);
ALTER TABLE llx_proddeviso_change_task ADD INDEX idx_proddeviso_change_task_fk_phase (fk_change_phase);
ALTER TABLE llx_proddeviso_change_task ADD INDEX idx_proddeviso_change_task_status (status);
ALTER TABLE llx_proddeviso_change_task ADD INDEX idx_proddeviso_change_task_assigned (fk_user_assigned);
ALTER TABLE llx_proddeviso_change_task ADD CONSTRAINT fk_proddeviso_change_task_request FOREIGN KEY (fk_change_request) REFERENCES llx_proddeviso_change_request(rowid);
ALTER TABLE llx_proddeviso_change_task ADD CONSTRAINT fk_proddeviso_change_task_phase FOREIGN KEY (fk_change_phase) REFERENCES llx_proddeviso_change_phase(rowid);
