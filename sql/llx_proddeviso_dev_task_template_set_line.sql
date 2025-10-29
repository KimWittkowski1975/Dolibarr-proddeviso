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

CREATE TABLE llx_proddeviso_dev_task_template_set_line(
	rowid               integer AUTO_INCREMENT PRIMARY KEY NOT NULL,
	fk_template_set     integer NOT NULL,
	fk_task_template    integer NOT NULL
) ENGINE=innodb;

ALTER TABLE llx_proddeviso_dev_task_template_set_line ADD INDEX idx_proddeviso_dev_task_template_set_line_set (fk_template_set);
ALTER TABLE llx_proddeviso_dev_task_template_set_line ADD INDEX idx_proddeviso_dev_task_template_set_line_task (fk_task_template);
ALTER TABLE llx_proddeviso_dev_task_template_set_line ADD CONSTRAINT fk_proddeviso_dev_task_template_set_line_set FOREIGN KEY (fk_template_set) REFERENCES llx_proddeviso_dev_task_template_set (rowid);
