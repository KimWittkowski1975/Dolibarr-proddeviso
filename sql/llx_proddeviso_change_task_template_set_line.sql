-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.

CREATE TABLE llx_proddeviso_change_task_template_set_line
(
	rowid              integer AUTO_INCREMENT PRIMARY KEY NOT NULL,
	fk_template_set    integer NOT NULL,
	fk_task_template   integer NOT NULL
) ENGINE=InnoDB;

ALTER TABLE llx_proddeviso_change_task_template_set_line ADD INDEX idx_proddeviso_change_task_template_set_line_set (fk_template_set);
ALTER TABLE llx_proddeviso_change_task_template_set_line ADD INDEX idx_proddeviso_change_task_template_set_line_task (fk_task_template);
