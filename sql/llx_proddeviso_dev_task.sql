-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.

CREATE TABLE llx_proddeviso_dev_task (
	rowid INTEGER AUTO_INCREMENT PRIMARY KEY NOT NULL,
	entity INTEGER DEFAULT 1 NOT NULL,
	fk_project INTEGER NOT NULL,
	fk_phase INTEGER NOT NULL,
	task_order INTEGER,
	task_name VARCHAR(255) NOT NULL,
	description TEXT,
	fk_user_assigned INTEGER DEFAULT NULL,
	external_user_name VARCHAR(255) DEFAULT NULL,
	external_user_email VARCHAR(255) DEFAULT NULL,
	status INTEGER DEFAULT 0 NOT NULL,
	progress_percent INTEGER DEFAULT 0,
	due_date DATE,
	start_date DATE,
	started_date DATETIME DEFAULT NULL,
	completed_date DATETIME DEFAULT NULL,
	note_processing TEXT,
	fk_user_signature INTEGER DEFAULT NULL,
	signature_date DATETIME DEFAULT NULL,
	note_public TEXT,
	note_private TEXT,
	date_creation DATETIME NOT NULL,
	tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	fk_user_creat INTEGER,
	fk_user_modif INTEGER
) ENGINE=innodb DEFAULT CHARSET=utf8;
