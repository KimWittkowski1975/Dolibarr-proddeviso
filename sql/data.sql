-- Copyright (C) ---Replace with your own copyright and developer email---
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
-- along with this program.  If not, see <https://www.gnu.org/licenses/>.


-- delete from llx_proddeviso_dev_project;
--INSERT INTO llx_proddeviso_dev_project VALUES (1, 1, 'mydata');


-- delete from llx_c_mydictionarytabme;
--INSERT INTO llx_c_mydictionarytabme (code,label,active) VALUES ('ABC', 'Label ABC',   1);
--INSERT INTO llx_c_mydictionarytabme (code,label,active) VALUES ('DEF', 'Label DEF', 1);


-- new types of automatic events to record in agenda
-- 'code' must be a value matching 'DEVPROJECT_ACTION'
-- 'elementtype' must be value 'proddeviso' ('dev_project@proddeviso' may be possible but should not be required)

--insert into llx_c_action_trigger (code,label,description,elementtype,rang) values ('DEVPROJECT_VALIDATE','DevProject validated','Executed when dev_project is validated', 'dev_project@proddeviso', 1000);
--insert into llx_c_action_trigger (code,label,description,elementtype,rang) values ('DEVPROJECT_UNVALIDATE','DevProject unvalidated','Executed when dev_project is unvalidated', 'dev_project@proddeviso', 1001);
--insert into llx_c_action_trigger (code,label,description,elementtype,rang) values ('DEVPROJECT_DELETE','DevProject deleted','Executed when dev_project deleted', 'dev_project@proddeviso', 1004);
