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
 * \file        class/change_task.class.php
 * \ingroup     proddeviso
 * \brief       Class for ChangeTask - Change Request Tasks
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/commonobject.class.php';

/**
 * Class for ChangeTask
 */
class ChangeTask extends CommonObject
{
	/**
	 * @var string ID of module.
	 */
	public $module = 'proddeviso';

	/**
	 * @var string ID to identify managed object.
	 */
	public $element = 'change_task';

	/**
	 * @var string Name of table without prefix where object is stored.
	 */
	public $table_element = 'proddeviso_change_task';

	/**
	 * Status constants
	 */
	const STATUS_NOT_STARTED = 0;
	const STATUS_IN_PROGRESS = 1;
	const STATUS_COMPLETED = 3;
	const STATUS_BLOCKED = 9;

	public $rowid;
	public $entity;
	public $fk_change_request;
	public $fk_change_phase;
	public $task_order;
	public $task_name;
	public $description;
	public $fk_user_assigned;
	public $external_user_name;
	public $external_user_email;
	public $status;
	public $progress_percent;
	public $due_date;
	public $started_date;
	public $completed_date;
	public $note_processing;
	public $note_public;
	public $note_private;
	public $date_creation;
	public $tms;
	public $fk_user_creat;
	public $fk_user_modif;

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
	 * Create task in database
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

		if (!isset($this->status)) {
			$this->status = self::STATUS_NOT_STARTED;
		}

		if (!isset($this->progress_percent)) {
			$this->progress_percent = 0;
		}

		$sql = "INSERT INTO ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " (entity, fk_change_request, fk_change_phase, task_order, task_name, description,";
		$sql .= " fk_user_assigned, external_user_name, external_user_email,";
		$sql .= " status, progress_percent, due_date, note_processing, note_public, note_private,";
		$sql .= " date_creation, fk_user_creat)";
		$sql .= " VALUES (";
		$sql .= $this->entity.", ";
		$sql .= (int)$this->fk_change_request.", ";
		$sql .= (int)$this->fk_change_phase.", ";
		$sql .= (int)$this->task_order.", ";
		$sql .= "'".$this->db->escape($this->task_name)."', ";
		$sql .= "'".$this->db->escape($this->description)."', ";
		$sql .= ($this->fk_user_assigned ? (int)$this->fk_user_assigned : "NULL").", ";
		$sql .= ($this->external_user_name ? "'".$this->db->escape($this->external_user_name)."'" : "NULL").", ";
		$sql .= ($this->external_user_email ? "'".$this->db->escape($this->external_user_email)."'" : "NULL").", ";
		$sql .= (int)$this->status.", ";
		$sql .= (int)$this->progress_percent.", ";
		$sql .= ($this->due_date ? "'".$this->db->idate($this->due_date)."'" : "NULL").", ";
		$sql .= ($this->note_processing ? "'".$this->db->escape($this->note_processing)."'" : "NULL").", ";
		$sql .= ($this->note_public ? "'".$this->db->escape($this->note_public)."'" : "NULL").", ";
		$sql .= ($this->note_private ? "'".$this->db->escape($this->note_private)."'" : "NULL").", ";
		$sql .= "'".$this->db->idate(dol_now())."', ";
		$sql .= $user->id;
		$sql .= ")";

		$result = $this->db->query($sql);
		if ($result) {
			$this->id = $this->db->last_insert_id(MAIN_DB_PREFIX.$this->table_element);
			
			if (!$notrigger && !empty($this->external_user_email)) {
				$this->call_trigger('CHANGETASK_CREATE', $user);
			}
			
			$this->db->commit();
			return $this->id;
		} else {
			$this->error = $this->db->lasterror();
			$this->db->rollback();
			return -1;
		}
	}

	/**
	 * Fetch task from database
	 *
	 * @param   int     $id     Id object
	 * @return  int             <0 if KO, 0 if not found, >0 if OK
	 */
	public function fetch($id)
	{
		$sql = "SELECT rowid, entity, fk_change_request, fk_change_phase, task_order, task_name, description,";
		$sql .= " fk_user_assigned, external_user_name, external_user_email,";
		$sql .= " status, progress_percent, due_date, started_date, completed_date,";
		$sql .= " note_processing, note_public, note_private, date_creation, tms, fk_user_creat, fk_user_modif";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE rowid = ".(int)$id;

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			if ($obj) {
				$this->id = $obj->rowid;
				$this->rowid = $obj->rowid;
				$this->entity = $obj->entity;
				$this->fk_change_request = $obj->fk_change_request;
				$this->fk_change_phase = $obj->fk_change_phase;
				$this->task_order = $obj->task_order;
				$this->task_name = $obj->task_name;
				$this->description = $obj->description;
				$this->fk_user_assigned = $obj->fk_user_assigned;
				$this->external_user_name = $obj->external_user_name;
				$this->external_user_email = $obj->external_user_email;
				$this->status = $obj->status;
				$this->progress_percent = $obj->progress_percent;
				$this->due_date = $this->db->jdate($obj->due_date);
				$this->started_date = $this->db->jdate($obj->started_date);
				$this->completed_date = $this->db->jdate($obj->completed_date);
				$this->note_processing = $obj->note_processing;
				$this->note_public = $obj->note_public;
				$this->note_private = $obj->note_private;
				$this->date_creation = $this->db->jdate($obj->date_creation);
				$this->tms = $this->db->jdate($obj->tms);
				$this->fk_user_creat = $obj->fk_user_creat;
				$this->fk_user_modif = $obj->fk_user_modif;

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
	 * Update task in database
	 *
	 * @param   User    $user       User that modifies
	 * @param   bool    $notrigger  false=launch triggers after, true=disable triggers
	 * @return  int                 <0 if KO, >0 if OK
	 */
	public function update(User $user, $notrigger = false)
	{
		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element." SET";
		$sql .= " task_order = ".(int)$this->task_order.",";
		$sql .= " task_name = '".$this->db->escape($this->task_name)."',";
		$sql .= " description = '".$this->db->escape($this->description)."',";
		$sql .= " fk_user_assigned = ".($this->fk_user_assigned ? (int)$this->fk_user_assigned : "NULL").",";
		$sql .= " external_user_name = ".($this->external_user_name ? "'".$this->db->escape($this->external_user_name)."'" : "NULL").",";
		$sql .= " external_user_email = ".($this->external_user_email ? "'".$this->db->escape($this->external_user_email)."'" : "NULL").",";
		$sql .= " status = ".(int)$this->status.",";
		$sql .= " progress_percent = ".(isset($this->progress_percent) ? (int)$this->progress_percent : 0).",";
		$sql .= " due_date = ".($this->due_date ? "'".$this->db->idate($this->due_date)."'" : "NULL").",";
		$sql .= " started_date = ".($this->started_date ? "'".$this->db->idate($this->started_date)."'" : "NULL").",";
		$sql .= " completed_date = ".($this->completed_date ? "'".$this->db->idate($this->completed_date)."'" : "NULL").",";
		$sql .= " note_processing = ".($this->note_processing ? "'".$this->db->escape($this->note_processing)."'" : "NULL").",";
		$sql .= " note_public = ".($this->note_public ? "'".$this->db->escape($this->note_public)."'" : "NULL").",";
		$sql .= " note_private = ".($this->note_private ? "'".$this->db->escape($this->note_private)."'" : "NULL").",";
		$sql .= " fk_user_modif = ".$user->id;
		$sql .= " WHERE rowid = ".(int)$this->id;

		$result = $this->db->query($sql);
		if ($result) {
			if (!$notrigger) {
				$this->call_trigger('CHANGETASK_MODIFY', $user);
			}
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Update task progress percentage
	 *
	 * @param   User    $user               User making the update
	 * @param   int     $progress_percent   Progress percentage (0-100)
	 * @return  int                         <0 if KO, >0 if OK
	 */
	public function updateProgress(User $user, $progress_percent)
	{
		if ($progress_percent < 0) {
			$progress_percent = 0;
		}
		if ($progress_percent > 100) {
			$progress_percent = 100;
		}

		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " SET progress_percent = ".(int)$progress_percent;
		$sql .= ", fk_user_modif = ".$user->id;
		$sql .= " WHERE rowid = ".(int)$this->id;

		if ($this->db->query($sql)) {
			$this->progress_percent = $progress_percent;
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Change task status with automatic timestamp tracking
	 *
	 * @param   User    $user           User making the change
	 * @param   int     $new_status     New status (0=Not Started, 1=In Progress, 3=Completed)
	 * @return  int                     <0 if KO, >0 if OK
	 */
	public function setStatus(User $user, $new_status)
	{
		$old_status = $this->status;
		
		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " SET status = ".(int)$new_status;
		
		// Track when task is started
		if ($old_status == self::STATUS_NOT_STARTED && $new_status == self::STATUS_IN_PROGRESS) {
			$sql .= ", started_date = '".$this->db->idate(dol_now())."'";
			$sql .= ", progress_percent = 1";
		}
		
		// Track when task is completed
		if ($new_status == self::STATUS_COMPLETED) {
			$sql .= ", completed_date = '".$this->db->idate(dol_now())."'";
			$sql .= ", progress_percent = 100";
		}
		
		// Reset completion date if moving back from completed
		if ($old_status == self::STATUS_COMPLETED && $new_status != self::STATUS_COMPLETED) {
			$sql .= ", completed_date = NULL";
		}
		
		$sql .= ", fk_user_modif = ".$user->id;
		$sql .= " WHERE rowid = ".(int)$this->id;

		if ($this->db->query($sql)) {
			$this->status = $new_status;
			
			if ($old_status == self::STATUS_NOT_STARTED && $new_status == self::STATUS_IN_PROGRESS) {
				$this->started_date = dol_now();
				$this->progress_percent = 1;
			}
			if ($new_status == self::STATUS_COMPLETED) {
				$this->completed_date = dol_now();
				$this->progress_percent = 100;
			}
			if ($old_status == self::STATUS_COMPLETED && $new_status != self::STATUS_COMPLETED) {
				$this->completed_date = null;
			}
			
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Update processing notes
	 *
	 * @param   User    $user   User making the update
	 * @param   string  $notes  Processing notes
	 * @return  int             <0 if KO, >0 if OK
	 */
	public function updateProcessingNotes(User $user, $notes)
	{
		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " SET note_processing = '".$this->db->escape($notes)."'";
		$sql .= ", fk_user_modif = ".$user->id;
		$sql .= " WHERE rowid = ".(int)$this->id;

		if ($this->db->query($sql)) {
			$this->note_processing = $notes;
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Get status label
	 *
	 * @param   int     $mode   0=long label, 1=short label, 2=Picto + short label, 3=Picto, 4=Picto + long label, 5=Short label + Picto
	 * @return  string          Label
	 */
	public function getLibStatut($mode = 0)
	{
		return $this->LibStatut($this->status, $mode);
	}

	/**
	 * Return the status label
	 *
	 * @param   int     $status Status
	 * @param   int     $mode   0=long label, 1=short label, 2=Picto + short label, 3=Picto, 4=Picto + long label, 5=Short label + Picto
	 * @return  string          Label
	 */
	public function LibStatut($status, $mode = 0)
	{
		global $langs;

		$statusType = 'status4';
		$statusLabel = '';
		$statusLabelShort = '';

		if ($status == self::STATUS_NOT_STARTED) {
			$statusType = 'status0';
			$statusLabel = $langs->trans('NotStarted');
			$statusLabelShort = $langs->trans('NotStarted');
		} elseif ($status == self::STATUS_IN_PROGRESS) {
			$statusType = 'status1';
			$statusLabel = $langs->trans('InProgress');
			$statusLabelShort = $langs->trans('InProgress');
		} elseif ($status == self::STATUS_COMPLETED) {
			$statusType = 'status6';
			$statusLabel = $langs->trans('Completed');
			$statusLabelShort = $langs->trans('Completed');
		} elseif ($status == self::STATUS_BLOCKED) {
			$statusType = 'status9';
			$statusLabel = $langs->trans('Blocked');
			$statusLabelShort = $langs->trans('Blocked');
		}

		return dolGetStatus($statusLabel, $statusLabelShort, '', $statusType, $mode);
	}
}
