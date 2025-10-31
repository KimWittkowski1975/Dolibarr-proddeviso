-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.

CREATE TABLE llx_proddeviso_change_task_template_set
(
	rowid           integer AUTO_INCREMENT PRIMARY KEY NOT NULL,
	entity          integer DEFAULT 1 NOT NULL,
	template_name   varchar(100) NOT NULL,
	description     text,
	date_creation   datetime NOT NULL,
	tms             timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	fk_user_creat   integer,
	fk_user_modif   integer
) ENGINE=InnoDB;

ALTER TABLE llx_proddeviso_change_task_template_set ADD INDEX idx_proddeviso_change_task_template_set_entity (entity);
ALTER TABLE llx_proddeviso_change_task_template_set ADD UNIQUE INDEX uk_proddeviso_change_task_template_set_name (entity, template_name);
