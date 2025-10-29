-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.

CREATE TABLE llx_proddeviso_dev_document (
	rowid INTEGER AUTO_INCREMENT PRIMARY KEY NOT NULL,
	entity INTEGER DEFAULT 1 NOT NULL,
	fk_task INTEGER NOT NULL,
	filename VARCHAR(255) NOT NULL,
	filepath VARCHAR(255) NOT NULL,
	filesize INTEGER,
	mimetype VARCHAR(128),
	description TEXT,
	upload_date DATETIME NOT NULL,
	fk_user_upload INTEGER NOT NULL
) ENGINE=innodb DEFAULT CHARSET=utf8;
