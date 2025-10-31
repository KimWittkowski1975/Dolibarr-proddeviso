-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.

ALTER TABLE llx_proddeviso_change_task_template_set_line ADD CONSTRAINT fk_proddeviso_change_task_template_set_line_set FOREIGN KEY (fk_template_set) REFERENCES llx_proddeviso_change_task_template_set (rowid);
