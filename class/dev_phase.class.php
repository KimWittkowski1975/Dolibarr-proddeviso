<?php
/* Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file        class/dev_phase.class.php
 * \ingroup     proddeviso
 * \brief       Class for DevPhase - ISO 13485 Development Phases
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/commonobject.class.php';

/**
 * Class for DevPhase
 */
class DevPhase extends CommonObject
{
	/**
	 * @var string ID of module.
	 */
	public $module = 'proddeviso';

	/**
	 * @var string ID to identify managed object.
	 */
	public $element = 'dev_phase';

	/**
	 * @var string Name of table without prefix where object is stored.
	 */
	public $table_element = 'proddeviso_dev_phase';

	/**
	 * @var int ID
	 */
	public $rowid;

	/**
	 * @var int Entity
	 */
	public $entity;

	/**
	 * @var string Phase code
	 */
	public $phase_code;

	/**
	 * @var string Phase name
	 */
	public $phase_name;

	/**
	 * @var int Phase order
	 */
	public $phase_order;

	/**
	 * @var string Description
	 */
	public $description;

	/**
	 * @var string ISO reference
	 */
	public $iso_reference;

	/**
	 * @var int Is active
	 */
	public $is_active;

	/**
	 * @var string Date creation
	 */
	public $date_creation;

	/**
	 * @var string Date modification
	 */
	public $tms;

	/**
	 * Constructor
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct(DoliDB $db)
	{
		$this->db = $db;
	}

	/**
	 * Create phase in database
	 *
	 * @param   User    $user       User that creates
	 * @param   bool    $notrigger  false=launch triggers after, true=disable triggers
	 * @return  int                 <0 if KO, Id of created object if OK
	 */
	public function create(User $user, $notrigger = false)
	{
		global $conf;

		$this->db->begin();

		if (empty($this->entity)) {
			$this->entity = $conf->entity;
		}

		if (!isset($this->is_active)) {
			$this->is_active = 1;
		}

		$sql = "INSERT INTO ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " (entity, phase_code, phase_name, phase_order, description, iso_reference, is_active, date_creation)";
		$sql .= " VALUES (";
		$sql .= $this->entity.", ";
		$sql .= "'".$this->db->escape($this->phase_code)."', ";
		$sql .= "'".$this->db->escape($this->phase_name)."', ";
		$sql .= (int)$this->phase_order.", ";
		$sql .= "'".$this->db->escape($this->description)."', ";
		$sql .= "'".$this->db->escape($this->iso_reference)."', ";
		$sql .= (int)$this->is_active.", ";
		$sql .= "'".$this->db->idate(dol_now())."'";
		$sql .= ")";

		$result = $this->db->query($sql);
		if ($result) {
			$this->id = $this->db->last_insert_id(MAIN_DB_PREFIX.$this->table_element);
			$this->db->commit();
			return $this->id;
		} else {
			$this->error = $this->db->lasterror();
			$this->db->rollback();
			return -1;
		}
	}

	/**
	 * Load object in memory from the database
	 *
	 * @param   int     $id     Id object
	 * @return  int             <0 if KO, 0 if not found, >0 if OK
	 */
	public function fetch($id)
	{
		$sql = "SELECT rowid, entity, phase_code, phase_name, phase_order, description,";
		$sql .= " iso_reference, is_active, date_creation, tms";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE rowid = ".(int)$id;

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			if ($obj) {
				$this->id = $obj->rowid;
				$this->rowid = $obj->rowid;
				$this->entity = $obj->entity;
				$this->phase_code = $obj->phase_code;
				$this->phase_name = $obj->phase_name;
				$this->phase_order = $obj->phase_order;
				$this->description = $obj->description;
				$this->iso_reference = $obj->iso_reference;
				$this->is_active = $obj->is_active;
				$this->date_creation = $this->db->jdate($obj->date_creation);
				$this->tms = $this->db->jdate($obj->tms);

				$this->db->free($resql);
				return 1;
			} else {
				$this->db->free($resql);
				return 0;
			}
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Update phase in database
	 *
	 * @param   User    $user       User that modifies
	 * @param   bool    $notrigger  false=launch triggers after, true=disable triggers
	 * @return  int                 <0 if KO, >0 if OK
	 */
	public function update(User $user, $notrigger = false)
	{
		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element." SET";
		$sql .= " phase_code = '".$this->db->escape($this->phase_code)."',";
		$sql .= " phase_name = '".$this->db->escape($this->phase_name)."',";
		$sql .= " phase_order = ".(int)$this->phase_order.",";
		$sql .= " description = '".$this->db->escape($this->description)."',";
		$sql .= " iso_reference = '".$this->db->escape($this->iso_reference)."',";
		$sql .= " is_active = ".(int)$this->is_active;
		$sql .= " WHERE rowid = ".(int)$this->id;

		$result = $this->db->query($sql);
		if ($result) {
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Delete phase from database
	 *
	 * @param   User    $user       User that deletes
	 * @param   bool    $notrigger  false=launch triggers after, true=disable triggers
	 * @return  int                 <0 if KO, >0 if OK
	 */
	public function delete(User $user, $notrigger = false)
	{
		$sql = "DELETE FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE rowid = ".(int)$this->id;

		$result = $this->db->query($sql);
		if ($result) {
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Get all active phases
	 *
	 * @return  array   Array of DevPhase objects
	 */
	public function fetchAll()
	{
		global $conf;

		$phases = array();

		$sql = "SELECT rowid FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE entity IN (".getEntity('proddeviso').")";
		$sql .= " AND is_active = 1";
		$sql .= " ORDER BY phase_order ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			for ($i = 0; $i < $num; $i++) {
				$obj = $this->db->fetch_object($resql);
				$phase = new DevPhase($this->db);
				if ($phase->fetch($obj->rowid) > 0) {
					$phases[] = $phase;
				}
			}
			$this->db->free($resql);
		}

		return $phases;
	}

	/**
	 * Get phases for a specific project with task counts
	 *
	 * @param   int     $project_id     Project ID
	 * @return  array                   Array of phases with task info
	 */
	public function getPhasesByProject($project_id)
	{
		$phases = array();

		$sql = "SELECT p.rowid, p.phase_code, p.phase_name, p.phase_order, p.description, p.iso_reference,";
		$sql .= " COUNT(t.rowid) as total_tasks,";
		$sql .= " SUM(CASE WHEN t.status = 3 THEN 1 ELSE 0 END) as completed_tasks";
		$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_phase as p";
		$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."proddeviso_dev_task as t ON t.fk_phase = p.rowid AND t.fk_project = ".(int)$project_id;
		$sql .= " WHERE p.is_active = 1";
		$sql .= " GROUP BY p.rowid, p.phase_code, p.phase_name, p.phase_order, p.description, p.iso_reference";
		$sql .= " ORDER BY p.phase_order ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			for ($i = 0; $i < $num; $i++) {
				$obj = $this->db->fetch_object($resql);
				$phases[] = array(
					'id' => $obj->rowid,
					'code' => $obj->phase_code,
					'name' => $obj->phase_name,
					'order' => $obj->phase_order,
					'description' => $obj->description,
					'iso_reference' => $obj->iso_reference,
					'total_tasks' => $obj->total_tasks,
					'completed_tasks' => $obj->completed_tasks,
					'percent' => ($obj->total_tasks > 0) ? round(($obj->completed_tasks / $obj->total_tasks) * 100) : 0,
					'is_complete' => ($obj->total_tasks > 0 && $obj->total_tasks == $obj->completed_tasks)
				);
			}
			$this->db->free($resql);
		}

		return $phases;
	}
}
