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
 * \file        class/dev_task.class.php
 * \ingroup     proddeviso
 * \brief       Class for DevTask - Development Project Tasks
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/commonobject.class.php';

/**
 * Class for DevTask
 */
class DevTask extends CommonObject
{
	/**
	 * @var string ID of module.
	 */
	public $module = 'proddeviso';

	/**
	 * @var string ID to identify managed object.
	 */
	public $element = 'dev_task';

	/**
	 * @var string Name of table without prefix where object is stored.
	 */
	public $table_element = 'proddeviso_dev_task';

	/**
	 * Status constants
	 */
	const STATUS_NOT_STARTED = 0;
	const STATUS_IN_PROGRESS = 1;
	const STATUS_UNDER_REVIEW = 2;
	const STATUS_COMPLETED = 3;
	const STATUS_BLOCKED = 9;

	/**
	 * @var int ID
	 */
	public $rowid;

	/**
	 * @var int Entity
	 */
	public $entity;

	/**
	 * @var int Project ID
	 */
	public $fk_project;

	/**
	 * @var int Phase ID
	 */
	public $fk_phase;

	/**
	 * @var int Task order
	 */
	public $task_order;

	/**
	 * @var string Task name
	 */
	public $task_name;

	/**
	 * @var string Description
	 */
	public $description;

	/**
	 * @var int Assigned user ID (NULL if external)
	 */
	public $fk_user_assigned;

	/**
	 * @var string External user name
	 */
	public $external_user_name;

	/**
	 * @var string External user email
	 */
	public $external_user_email;

	/**
	 * @var int Status
	 */
	public $status;

	/**
	 * @var int Progress percentage (0-100)
	 */
	public $progress_percent;

	/**
	 * @var string Date when task was started
	 */
	public $started_date;

	/**
	 * @var string Processing notes
	 */
	public $note_processing;

	/**
	 * @var string Start date
	 */
	public $start_date;

	/**
	 * @var string Completed date
	 */
	public $completed_date;

	/**
	 * @var int User who signed
	 */
	public $fk_user_signature;

	/**
	 * @var string Signature date
	 */
	public $signature_date;

	/**
	 * @var string Public note
	 */
	public $note_public;

	/**
	 * @var string Private note
	 */
	public $note_private;

	/**
	 * @var string Date creation
	 */
	public $date_creation;

	/**
	 * @var string Date modification
	 */
	public $tms;

	/**
	 * @var int User who created
	 */
	public $fk_user_creat;

	/**
	 * @var int User who modified
	 */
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

		$sql = "INSERT INTO ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " (entity, fk_project, fk_phase, task_order, task_name, description,";
		$sql .= " fk_user_assigned, external_user_name, external_user_email,";
		$sql .= " status, progress_percent, due_date, start_date, started_date, note_processing, note_public, note_private,";
		$sql .= " date_creation, fk_user_creat)";
		$sql .= " VALUES (";
		$sql .= $this->entity.", ";
		$sql .= (int)$this->fk_project.", ";
		$sql .= (int)$this->fk_phase.", ";
		$sql .= (int)$this->task_order.", ";
		$sql .= "'".$this->db->escape($this->task_name)."', ";
		$sql .= "'".$this->db->escape($this->description)."', ";
		$sql .= ($this->fk_user_assigned ? (int)$this->fk_user_assigned : "NULL").", ";
		$sql .= ($this->external_user_name ? "'".$this->db->escape($this->external_user_name)."'" : "NULL").", ";
		$sql .= ($this->external_user_email ? "'".$this->db->escape($this->external_user_email)."'" : "NULL").", ";
		$sql .= (int)$this->status.", ";
		$sql .= (isset($this->progress_percent) ? (int)$this->progress_percent : 0).", ";
		$sql .= ($this->due_date ? "'".$this->db->idate($this->due_date)."'" : "NULL").", ";
		$sql .= ($this->start_date ? "'".$this->db->idate($this->start_date)."'" : "NULL").", ";
		$sql .= ($this->started_date ? "'".$this->db->idate($this->started_date)."'" : "NULL").", ";
		$sql .= ($this->note_processing ? "'".$this->db->escape($this->note_processing)."'" : "NULL").", ";
		$sql .= ($this->note_public ? "'".$this->db->escape($this->note_public)."'" : "NULL").", ";
		$sql .= ($this->note_private ? "'".$this->db->escape($this->note_private)."'" : "NULL").", ";
		$sql .= "'".$this->db->idate(dol_now())."', ";
		$sql .= $user->id;
		$sql .= ")";

		$result = $this->db->query($sql);
		if ($result) {
			$this->id = $this->db->last_insert_id(MAIN_DB_PREFIX.$this->table_element);
			
			// Create document directory for this task
			$this->createTaskDocumentDir();
			
			// Trigger email notification if external user
			if (!$notrigger && !empty($this->external_user_email)) {
				// Call trigger
				$this->call_trigger('DEVTASK_CREATE', $user);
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
	 * Load object in memory from the database
	 *
	 * @param   int     $id     Id object
	 * @return  int             <0 if KO, 0 if not found, >0 if OK
	 */
	public function fetch($id)
	{
		$sql = "SELECT rowid, entity, fk_project, fk_phase, task_order, task_name, description,";
		$sql .= " fk_user_assigned, external_user_name, external_user_email,";
		$sql .= " status, progress_percent, due_date, start_date, started_date, completed_date,";
		$sql .= " fk_user_signature, signature_date, note_processing,";
		$sql .= " note_public, note_private, date_creation, tms, fk_user_creat, fk_user_modif";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE rowid = ".(int)$id;

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			if ($obj) {
				$this->id = $obj->rowid;
				$this->rowid = $obj->rowid;
				$this->entity = $obj->entity;
				$this->fk_project = $obj->fk_project;
				$this->fk_phase = $obj->fk_phase;
				$this->task_order = $obj->task_order;
				$this->task_name = $obj->task_name;
				$this->description = $obj->description;
				$this->fk_user_assigned = $obj->fk_user_assigned;
				$this->external_user_name = $obj->external_user_name;
				$this->external_user_email = $obj->external_user_email;
				$this->status = $obj->status;
				$this->progress_percent = $obj->progress_percent;
				$this->due_date = $this->db->jdate($obj->due_date);
				$this->start_date = $this->db->jdate($obj->start_date);
				$this->started_date = $this->db->jdate($obj->started_date);
				$this->completed_date = $this->db->jdate($obj->completed_date);
				$this->fk_user_signature = $obj->fk_user_signature;
				$this->signature_date = $this->db->jdate($obj->signature_date);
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
		$sql .= " start_date = ".($this->start_date ? "'".$this->db->idate($this->start_date)."'" : "NULL").",";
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
				$this->call_trigger('DEVTASK_MODIFY', $user);
			}
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Delete task from database
	 *
	 * @param   User    $user       User that deletes
	 * @param   bool    $notrigger  false=launch triggers after, true=disable triggers
	 * @return  int                 <0 if KO, >0 if OK
	 */
	public function delete(User $user, $notrigger = false)
	{
		// Delete related documents first
		$sql = "DELETE FROM ".MAIN_DB_PREFIX."proddeviso_dev_document";
		$sql .= " WHERE fk_task = ".(int)$this->id;
		$this->db->query($sql);

		// Delete task
		$sql = "DELETE FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE rowid = ".(int)$this->id;

		$result = $this->db->query($sql);
		if ($result) {
			if (!$notrigger) {
				$this->call_trigger('DEVTASK_DELETE', $user);
			}
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Sign task completion
	 *
	 * @param   User    $user       User that signs
	 * @return  int                 <0 if KO, >0 if OK
	 */
	public function sign(User $user, $signature_name = '', $signature_date = null, $signature_comment = '')
	{
		global $langs;
		
		// Use provided signature date or current time
		$sign_date = !empty($signature_date) ? $signature_date : dol_now();
		
		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element." SET";
		$sql .= " fk_user_signature = ".$user->id.",";
		$sql .= " signature_date = '".$this->db->idate($sign_date)."',";
		$sql .= " completed_date = '".$this->db->idate(dol_now())."',";
		$sql .= " status = ".self::STATUS_COMPLETED;
		$sql .= " WHERE rowid = ".(int)$this->id;

		$result = $this->db->query($sql);
		if ($result) {
			$this->fk_user_signature = $user->id;
			$this->signature_date = $sign_date;
			$this->completed_date = dol_now();
			$this->status = self::STATUS_COMPLETED;
			
			// Store signature comment in private note if provided
			if (!empty($signature_comment)) {
				$this->note_private = (!empty($this->note_private) ? $this->note_private."\n\n" : '');
				$this->note_private .= "=== Signature ===\n";
				$this->note_private .= "Signed by: ".(!empty($signature_name) ? $signature_name : $user->getFullName($langs))."\n";
				$this->note_private .= "Date: ".dol_print_date($sign_date, 'dayhour')."\n";
				$this->note_private .= "Comment: ".$signature_comment."\n";
				$this->updateCommon($user);
			}
			
			$this->call_trigger('DEVTASK_SIGN', $user);
			return 1;
		} else {
			$this->error = $this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Get documents for this task
	 *
	 * @return  array   Array of documents
	 */
	public function getDocuments()
	{
		$documents = array();

		$sql = "SELECT rowid, filename, filepath, filesize, mimetype, description,";
		$sql .= " upload_date, fk_user_upload";
		$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_document";
		$sql .= " WHERE fk_task = ".(int)$this->id;
		$sql .= " ORDER BY upload_date DESC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			for ($i = 0; $i < $num; $i++) {
				$obj = $this->db->fetch_object($resql);
				$documents[] = array(
					'id' => $obj->rowid,
					'filename' => $obj->filename,
					'filepath' => $obj->filepath,
					'filesize' => $obj->filesize,
					'mimetype' => $obj->mimetype,
					'description' => $obj->description,
					'upload_date' => $this->db->jdate($obj->upload_date),
					'fk_user_upload' => $obj->fk_user_upload
				);
			}
			$this->db->free($resql);
		}

		return $documents;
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
		} elseif ($status == self::STATUS_UNDER_REVIEW) {
			$statusType = 'status3';
			$statusLabel = $langs->trans('UnderReview');
			$statusLabelShort = $langs->trans('Review');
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

	/**
	 * Update task progress percentage
	 *
	 * @param   User    $user       User making the update
	 * @param   int     $progress   Progress percentage (0-100)
	 * @return  int                 <0 if KO, >0 if OK
	 */
	public function updateProgress(User $user, $progress)
	{
		// Validate progress value
		if ($progress < 0) {
			$progress = 0;
		}
		if ($progress > 100) {
			$progress = 100;
		}
		
		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " SET progress_percent = ".(int)$progress;
		
		// Auto-set started date if progressing from 0%
		if ($this->progress_percent == 0 && $progress > 0 && empty($this->started_date)) {
			$sql .= ", started_date = '".$this->db->idate(dol_now())."'";
		}
		
		// Auto-complete if reaching 100%
		if ($progress == 100 && $this->status != self::STATUS_COMPLETED) {
			$sql .= ", status = ".self::STATUS_COMPLETED;
			$sql .= ", completed_date = '".$this->db->idate(dol_now())."'";
		}
		
		$sql .= ", fk_user_modif = ".$user->id;
		$sql .= " WHERE rowid = ".(int)$this->id;

		if ($this->db->query($sql)) {
			$this->progress_percent = $progress;
			if ($progress == 100) {
				$this->status = self::STATUS_COMPLETED;
				$this->completed_date = dol_now();
			}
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
			$sql .= ", progress_percent = 1"; // Set to 1% when started
		}
		
		// Track when task is completed
		if ($new_status == self::STATUS_COMPLETED) {
			$sql .= ", completed_date = '".$this->db->idate(dol_now())."'";
			$sql .= ", progress_percent = 100"; // Set to 100% when completed
		}
		
		// Reset completion date if moving back from completed
		if ($old_status == self::STATUS_COMPLETED && $new_status != self::STATUS_COMPLETED) {
			$sql .= ", completed_date = NULL";
		}
		
		$sql .= ", fk_user_modif = ".$user->id;
		$sql .= " WHERE rowid = ".(int)$this->id;

		if ($this->db->query($sql)) {
			$this->status = $new_status;
			
			// Update object properties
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
	 * Create document directory structure for this task
	 * Creates: /proddeviso/[PROJECT_REF]/task_[TASK_ID]/
	 *
	 * @return	int		1 if OK, <0 if KO
	 */
	public function createTaskDocumentDir()
	{
		global $conf;
		
		if (empty($this->id) || empty($this->fk_project)) {
			return -1;
		}
		
		// Get project ref
		require_once __DIR__ . '/dev_project.class.php';
		$project = new DevProject($this->db);
		if ($project->fetch($this->fk_project) > 0) {
			$project_ref = $project->ref ? $project->ref : 'project_' . $this->fk_project;
			$upload_dir = $conf->proddeviso->dir_output . '/' . $project_ref . '/task_' . $this->id;
			
			if (!is_dir($upload_dir)) {
				if (dol_mkdir($upload_dir) < 0) {
					$this->error = "Failed to create directory: " . $upload_dir;
					return -1;
				}
			}
			
			return 1;
		}
		
		return -1;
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
}
