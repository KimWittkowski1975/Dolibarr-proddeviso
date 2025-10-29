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

CREATE TABLE llx_proddeviso_change_request (
	rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
	entity INTEGER DEFAULT 1 NOT NULL,
	ref VARCHAR(128) NOT NULL,
	title VARCHAR(255) NOT NULL,
	description TEXT NOT NULL,
	justification TEXT,
	fk_product INTEGER NULL,
	fk_user_requester INTEGER NOT NULL,
	request_date DATE NOT NULL,
	priority INTEGER DEFAULT 2,
	category VARCHAR(50),
	current_phase VARCHAR(50),
	status INTEGER DEFAULT 0,
	decision VARCHAR(20),
	decision_date DATE NULL,
	decision_justification TEXT,
	implementation_notes TEXT,
	verification_notes TEXT,
	note_public TEXT,
	note_private TEXT,
	date_creation DATETIME NOT NULL,
	tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	fk_user_creat INTEGER,
	fk_user_modif INTEGER,
	last_main_doc VARCHAR(255),
	import_key VARCHAR(14),
	model_pdf VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
