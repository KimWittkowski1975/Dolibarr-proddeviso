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
-- You should have received a copy of the GNU General Public License
-- along with this program.  If not, see https://www.gnu.org/licenses/.

CREATE TABLE llx_proddeviso_dev_project(
	rowid INTEGER AUTO_INCREMENT PRIMARY KEY NOT NULL,
	entity INTEGER DEFAULT 1 NOT NULL,
	ref VARCHAR(128) NOT NULL,
	label VARCHAR(255) NOT NULL,
	description TEXT,
	fk_product INTEGER DEFAULT NULL,
	fk_project INTEGER DEFAULT NULL,
	fk_user_responsible INTEGER NOT NULL,
	start_date DATE,
	target_completion_date DATE,
	actual_completion_date DATE DEFAULT NULL,
	status INTEGER DEFAULT 0 NOT NULL,
	note_public TEXT,
	note_private TEXT,
	date_creation DATETIME NOT NULL,
	tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	fk_user_creat INTEGER,
	fk_user_modif INTEGER,
	last_main_doc VARCHAR(255),
	import_key VARCHAR(14),
	model_pdf VARCHAR(255)
) ENGINE=innodb DEFAULT CHARSET=utf8;
