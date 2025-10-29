-- Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.

-- BEGIN MODULEBUILDER INDEXES
ALTER TABLE llx_proddeviso_dev_project ADD INDEX idx_proddeviso_dev_project_rowid (rowid);
ALTER TABLE llx_proddeviso_dev_project ADD INDEX idx_proddeviso_dev_project_ref (ref);
ALTER TABLE llx_proddeviso_dev_project ADD INDEX idx_proddeviso_dev_project_fk_product (fk_product);
ALTER TABLE llx_proddeviso_dev_project ADD INDEX idx_proddeviso_dev_project_fk_project (fk_project);
ALTER TABLE llx_proddeviso_dev_project ADD INDEX idx_proddeviso_dev_project_status (status);
ALTER TABLE llx_proddeviso_dev_project ADD CONSTRAINT llx_proddeviso_dev_project_fk_user_creat FOREIGN KEY (fk_user_creat) REFERENCES llx_user(rowid);
ALTER TABLE llx_proddeviso_dev_project ADD CONSTRAINT llx_proddeviso_dev_project_fk_user_responsible FOREIGN KEY (fk_user_responsible) REFERENCES llx_user(rowid);
-- END MODULEBUILDER INDEXES


-- BEGIN MODULEBUILDER INDEXES
ALTER TABLE llx_proddeviso_dev_project ADD INDEX idx_proddeviso_dev_project_fieldobject (fieldobject);
-- END MODULEBUILDER INDEXES

--ALTER TABLE llx_proddeviso_dev_project ADD UNIQUE INDEX uk_proddeviso_dev_project_fieldxy(fieldx, fieldy);

--ALTER TABLE llx_proddeviso_dev_project ADD CONSTRAINT llx_proddeviso_dev_project_fk_field FOREIGN KEY (fk_field) REFERENCES llx_proddeviso_myotherobject(rowid);
