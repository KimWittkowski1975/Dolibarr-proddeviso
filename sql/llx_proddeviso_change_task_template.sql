-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.
--
-- This program is distributed in the hope that it will be useful,
-- but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- GNU General Public License for more details.
--
-- Change Management Task Templates
-- Task templates for change management workflow

CREATE TABLE llx_proddeviso_change_task_template(
	rowid           INTEGER AUTO_INCREMENT PRIMARY KEY,
	entity          INTEGER DEFAULT 1 NOT NULL,
	phase_name      VARCHAR(100) NOT NULL,
	task_order      INTEGER DEFAULT 0,
	task_name       VARCHAR(255) NOT NULL,
	description     TEXT,
	is_active       INTEGER DEFAULT 1,
	date_creation   DATETIME NOT NULL,
	tms             TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	fk_user_creat   INTEGER,
	fk_user_modif   INTEGER
) ENGINE=innodb;

ALTER TABLE llx_proddeviso_change_task_template ADD INDEX idx_proddeviso_change_task_template_phase (phase_name);
ALTER TABLE llx_proddeviso_change_task_template ADD INDEX idx_proddeviso_change_task_template_entity (entity);
