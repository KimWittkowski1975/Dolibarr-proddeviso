<?php
/* Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file        class/change_request.class.php
 * \ingroup     proddeviso
 * \brief       This file is a CRUD class file for ChangeRequest (Create/Read/Update/Delete)
 */

// Put here all includes required by your class file
require_once DOL_DOCUMENT_ROOT.'/core/class/commonobject.class.php';

/**
 * Class for ChangeRequest
 */
class ChangeRequest extends CommonObject
{
	/**
	 * @var string ID of module
	 */
	public $module = 'proddeviso';

	/**
	 * @var string ID to identify managed object.
	 */
	public $element = 'changerequest';

	/**
	 * @var string Name of table without prefix where object is stored. This is also the key used for extrafields management.
	 */
	public $table_element = 'proddeviso_change_request';

	/**
	 * @var int  Does this object support multicompany module ?
	 * 0=No test on entity, 1=Test with field entity, 'field@table'=Test with link by field@table
	 */
	public $ismultientitymanaged = 1;

	/**
	 * @var int  Does object support extrafields ? 0=No, 1=Yes
	 */
	public $isextrafieldmanaged = 1;

	/**
	 * @var string String with name of icon for changerequest. Must be a 'fa-xxx' fontawesome code (or 'fa-xxx_fa_color_size') or 'changerequest@proddeviso' if picto is file 'img/object_changerequest.png'.
	 */
	public $picto = 'fa-file-signature';

	// BEGIN MODULEBUILDER PROPERTIES
	/**
	 * @var array  Array with all fields and their property. Do not use it as a static var. It may be modified by constructor.
	 */
	public $fields=array(
		'rowid' => array('type'=>'integer', 'label'=>'TechnicalID', 'enabled'=>'1', 'position'=>1, 'notnull'=>1, 'visible'=>0, 'noteditable'=>'1', 'index'=>1, 'css'=>'left', 'comment'=>"Id"),
		'ref' => array('type'=>'varchar(128)', 'label'=>'Ref', 'enabled'=>'1', 'position'=>20, 'notnull'=>1, 'visible'=>1, 'index'=>1, 'searchall'=>1, 'showoncombobox'=>'1', 'validate'=>'1', 'comment'=>"Reference of object"),
		'entity' => array('type'=>'integer', 'label'=>'Entity', 'enabled'=>'1', 'position'=>10, 'notnull'=>1, 'visible'=>0, 'index'=>1),
		'title' => array('type'=>'varchar(255)', 'label'=>'Title', 'enabled'=>'1', 'position'=>30, 'notnull'=>1, 'visible'=>1, 'searchall'=>1, 'css'=>'minwidth300', 'cssview'=>'wordbreak', 'showoncombobox'=>'2', 'validate'=>'1'),
		'description' => array('type'=>'html', 'label'=>'Description', 'enabled'=>'1', 'position'=>40, 'notnull'=>1, 'visible'=>3),
		'justification' => array('type'=>'html', 'label'=>'Justification', 'enabled'=>'1', 'position'=>50, 'notnull'=>0, 'visible'=>3),
		'fk_product' => array('type'=>'integer:Product:product/class/product.class.php:1:(t.fk_product_type:=:0) OR (t.fk_product_type:=:1)', 'label'=>'Product', 'enabled'=>'1', 'position'=>60, 'notnull'=>0, 'visible'=>1, 'index'=>1, 'css'=>'maxwidth500 widthcentpercentminusxx', 'validate'=>'1'),
		'fk_user_requester' => array('type'=>'integer:User:user/class/user.class.php', 'label'=>'Requester', 'enabled'=>'1', 'position'=>70, 'notnull'=>1, 'visible'=>1, 'index'=>1, 'css'=>'maxwidth500 widthcentpercentminusxx', 'validate'=>'1'),
		'request_date' => array('type'=>'date', 'label'=>'RequestDate', 'enabled'=>'1', 'position'=>80, 'notnull'=>1, 'visible'=>1),
		'priority' => array('type'=>'integer', 'label'=>'Priority', 'enabled'=>'1', 'position'=>90, 'notnull'=>1, 'visible'=>1, 'default'=>'2', 'arrayofkeyval'=>array(1=>'Low', 2=>'Medium', 3=>'High', 4=>'Critical')),
		'category' => array('type'=>'varchar(50)', 'label'=>'Category', 'enabled'=>'1', 'position'=>100, 'notnull'=>0, 'visible'=>1),
		'current_phase' => array('type'=>'varchar(50)', 'label'=>'CurrentPhase', 'enabled'=>'1', 'position'=>110, 'notnull'=>0, 'visible'=>1),
		'status' => array('type'=>'integer', 'label'=>'Status', 'enabled'=>'1', 'position'=>500, 'notnull'=>1, 'visible'=>1, 'index'=>1, 'default'=>'0', 'arrayofkeyval'=>array('0'=>'Draft', '1'=>'Submitted', '2'=>'UnderReview', '3'=>'Approved', '4'=>'Rejected', '5'=>'OnHold', '9'=>'Implemented')),
		'decision' => array('type'=>'varchar(20)', 'label'=>'Decision', 'enabled'=>'1', 'position'=>120, 'notnull'=>0, 'visible'=>1),
		'decision_date' => array('type'=>'date', 'label'=>'DecisionDate', 'enabled'=>'1', 'position'=>130, 'notnull'=>0, 'visible'=>1),
		'decision_justification' => array('type'=>'html', 'label'=>'DecisionJustification', 'enabled'=>'1', 'position'=>140, 'notnull'=>0, 'visible'=>3),
		'implementation_notes' => array('type'=>'html', 'label'=>'ImplementationNotes', 'enabled'=>'1', 'position'=>150, 'notnull'=>0, 'visible'=>3),
		'verification_notes' => array('type'=>'html', 'label'=>'VerificationNotes', 'enabled'=>'1', 'position'=>160, 'notnull'=>0, 'visible'=>3),
		'note_public' => array('type'=>'html', 'label'=>'NotePublic', 'enabled'=>'1', 'position'=>400, 'notnull'=>0, 'visible'=>0, 'cssview'=>'wordbreak'),
		'note_private' => array('type'=>'html', 'label'=>'NotePrivate', 'enabled'=>'1', 'position'=>401, 'notnull'=>0, 'visible'=>0, 'cssview'=>'wordbreak'),
		'date_creation' => array('type'=>'datetime', 'label'=>'DateCreation', 'enabled'=>'1', 'position'=>500, 'notnull'=>1, 'visible'=>-2),
		'tms' => array('type'=>'timestamp', 'label'=>'DateModification', 'enabled'=>'1', 'position'=>501, 'notnull'=>0, 'visible'=>-2),
		'fk_user_creat' => array('type'=>'integer:User:user/class/user.class.php', 'label'=>'UserAuthor', 'enabled'=>'1', 'position'=>510, 'notnull'=>1, 'visible'=>-2, 'foreignkey'=>'llx_user.rowid'),
		'fk_user_modif' => array('type'=>'integer:User:user/class/user.class.php', 'label'=>'UserModif', 'enabled'=>'1', 'position'=>511, 'notnull'=>-1, 'visible'=>-2),
		'last_main_doc' => array('type'=>'varchar(255)', 'label'=>'LastMainDoc', 'enabled'=>'1', 'position'=>600, 'notnull'=>0, 'visible'=>0),
		'import_key' => array('type'=>'varchar(14)', 'label'=>'ImportId', 'enabled'=>'1', 'position'=>1000, 'notnull'=>-1, 'visible'=>-2),
		'model_pdf' => array('type'=>'varchar(255)', 'label'=>'Model pdf', 'enabled'=>'1', 'position'=>1010, 'notnull'=>-1, 'visible'=>0),
	);
	
	public $rowid;
	public $ref;
	public $entity;
	public $title;
	public $description;
	public $justification;
	public $fk_product;
	public $fk_user_requester;
	public $request_date;
	public $priority;
	public $category;
	public $current_phase;
	public $status;
	public $decision;
	public $decision_date;
	public $decision_justification;
	public $implementation_notes;
	public $verification_notes;
	public $note_public;
	public $note_private;
	public $date_creation;
	public $tms;
	public $fk_user_creat;
	public $fk_user_modif;
	public $last_main_doc;
	public $import_key;
	public $model_pdf;
	// END MODULEBUILDER PROPERTIES

	// Status constants
	const STATUS_DRAFT = 0;
	const STATUS_SUBMITTED = 1;
	const STATUS_UNDER_REVIEW = 2;
	const STATUS_APPROVED = 3;
	const STATUS_REJECTED = 4;
	const STATUS_ON_HOLD = 5;
	const STATUS_IMPLEMENTED = 9;

	// 8 ISO 13485:7.3.9 Change Management Phases
	const PHASE_SUBMISSION = 'Submission';
	const PHASE_INITIAL_REVIEW = 'InitialReview';
	const PHASE_IMPACT_ASSESSMENT = 'ImpactAssessment';
	const PHASE_DEPARTMENT_REVIEWS = 'DepartmentReviews';
	const PHASE_CCB_DECISION = 'CCBDecision';
	const PHASE_IMPLEMENTATION = 'Implementation';
	const PHASE_VERIFICATION = 'Verification';
	const PHASE_CLOSURE = 'Closure';

	/**
	 * Constructor
	 *
	 * @param DoliDb $db Database handler
	 */
	public function __construct(DoliDB $db)
	{
		global $conf, $langs;

		$this->db = $db;

		if (!getDolGlobalInt('MAIN_SHOW_TECHNICAL_ID') && isset($this->fields['rowid'])) {
			$this->fields['rowid']['visible'] = 0;
		}
		if (!isModEnabled('multicompany') && isset($this->fields['entity'])) {
			$this->fields['entity']['enabled'] = 0;
		}

		// Unset fields that are disabled
		foreach ($this->fields as $key => $val) {
			if (isset($val['enabled']) && empty($val['enabled'])) {
				unset($this->fields[$key]);
			}
		}

		// Translate some data of arrayofkeyval
		if (is_object($langs)) {
			foreach ($this->fields as $key => $val) {
				if (!empty($val['arrayofkeyval']) && is_array($val['arrayofkeyval'])) {
					foreach ($val['arrayofkeyval'] as $key2 => $val2) {
						$this->fields[$key]['arrayofkeyval'][$key2] = $langs->trans($val2);
					}
				}
			}
		}
	}

	/**
	 * Create object into database
	 *
	 * @param  User $user      User that creates
	 * @param  bool $notrigger false=launch triggers after, true=disable triggers
	 * @return int             0 < if KO, Id of created object if OK
	 */
	public function create(User $user, $notrigger = false)
	{
		global $conf;

		$error = 0;

		// Set date_creation before getNextNumRef
		$this->date_creation = dol_now();

		// Generate ref if not provided
		if (empty($this->ref)) {
			$this->ref = $this->getNextNumRef();
		}
		
		// Set current phase to Submission
		if (empty($this->current_phase)) {
			$this->current_phase = self::PHASE_SUBMISSION;
		}
		
		// Set request date if not set
		if (empty($this->request_date)) {
			$this->request_date = dol_now();
		}

		$result = $this->createCommon($user, $notrigger);

		if ($result > 0) {
			// Auto-create tasks from templates
			$resultTasks = $this->createTasksFromTemplate($user);
			if ($resultTasks < 0) {
				return -1;
			}
		}

		return $result;
	}

	/**
	 * Clone an object into another one
	 *
	 * @param  	User 	$user      	User that creates
	 * @param  	int 	$fromid     Id of object to clone
	 * @return 	mixed 				New object created, <0 if KO
	 */
	public function createFromClone(User $user, $fromid)
	{
		global $langs, $conf;

		$error = 0;

		dol_syslog(__METHOD__, LOG_DEBUG);

		$object = new self($this->db);

		$this->db->begin();

		// Load source object
		$result = $object->fetchCommon($fromid);
		if ($result > 0 && !empty($object->table_element)) {
			$object->id = 0;
			$object->ref = '';
			$object->status = self::STATUS_DRAFT;
			$object->current_phase = self::PHASE_SUBMISSION;
			$object->decision = '';
			$object->decision_date = null;
			$object->decision_justification = '';
			$object->implementation_notes = '';
			$object->verification_notes = '';

			// Create clone
			$result = $object->createCommon($user);
			if ($result > 0) {
				// Clone reviews
				$sql = "SELECT * FROM ".$this->db->prefix()."proddeviso_change_review";
				$sql .= " WHERE fk_change_request = ".((int) $fromid);
				
				$resql = $this->db->query($sql);
				if ($resql) {
					$num = $this->db->num_rows($resql);
					$i = 0;
					while ($i < $num) {
						$obj = $this->db->fetch_object($resql);
						$sql2 = "INSERT INTO ".$this->db->prefix()."proddeviso_change_review";
						$sql2 .= " (entity, fk_change_request, department_name, fk_user_reviewer, external_reviewer_name, external_reviewer_email, review_status, date_creation)";
						$sql2 .= " VALUES (".$conf->entity.", ".$object->id.", '".$this->db->escape($obj->department_name)."',";
						$sql2 .= " ".($obj->fk_user_reviewer ? (int)$obj->fk_user_reviewer : 'NULL').",";
						$sql2 .= " ".($obj->external_reviewer_name ? "'".$this->db->escape($obj->external_reviewer_name)."'" : 'NULL').",";
						$sql2 .= " ".($obj->external_reviewer_email ? "'".$this->db->escape($obj->external_reviewer_email)."'" : 'NULL').",";
						$sql2 .= " 0, '".$this->db->idate(dol_now())."')";
						$this->db->query($sql2);
						$i++;
					}
				}

				// Clone impact analysis
				$sql = "SELECT * FROM ".$this->db->prefix()."proddeviso_change_impact";
				$sql .= " WHERE fk_change_request = ".((int) $fromid);
				
				$resql = $this->db->query($sql);
				if ($resql) {
					$num = $this->db->num_rows($resql);
					$i = 0;
					while ($i < $num) {
						$obj = $this->db->fetch_object($resql);
						$sql2 = "INSERT INTO ".$this->db->prefix()."proddeviso_change_impact";
						$sql2 .= " (entity, fk_change_request, impact_area, risk_level, description, mitigation, date_creation)";
						$sql2 .= " VALUES (".$conf->entity.", ".$object->id.", '".$this->db->escape($obj->impact_area)."',";
						$sql2 .= " ".(int)$obj->risk_level.", ".($obj->description ? "'".$this->db->escape($obj->description)."'" : 'NULL').",";
						$sql2 .= " ".($obj->mitigation ? "'".$this->db->escape($obj->mitigation)."'" : 'NULL').",";
						$sql2 .= " '".$this->db->idate(dol_now())."')";
						$this->db->query($sql2);
						$i++;
					}
				}
			} else {
				$error++;
				$this->error = $object->error;
				$this->errors = $object->errors;
			}
		} else {
			$error++;
			$this->error = $object->error;
			$this->errors = $object->errors;
		}

		unset($object->context['createfromclone']);

		// End
		if (!$error) {
			$this->db->commit();
			return $object;
		} else {
			$this->db->rollback();
			return -1;
		}
	}

	/**
	 * Load object in memory from the database
	 *
	 * @param int    $id   Id object
	 * @param string $ref  Ref
	 * @return int         0 < if KO, 0 if not found, >0 if OK
	 */
	public function fetch($id, $ref = null)
	{
		$result = $this->fetchCommon($id, $ref);
		return $result;
	}

	/**
	 * Update object into database
	 *
	 * @param  User $user      User that modifies
	 * @param  bool $notrigger false=launch triggers after, true=disable triggers
	 * @return int             0 < if KO, >0 if OK
	 */
	public function update(User $user, $notrigger = false)
	{
		return $this->updateCommon($user, $notrigger);
	}

	/**
	 * Delete object in database
	 *
	 * @param User $user       User that deletes
	 * @param bool $notrigger  false=launch triggers after, true=disable triggers
	 * @return int             0 < if KO, >0 if OK
	 */
	public function delete(User $user, $notrigger = false)
	{
		// Delete related records first
		$sql = "DELETE FROM ".$this->db->prefix()."proddeviso_change_review WHERE fk_change_request = ".((int) $this->id);
		$this->db->query($sql);
		
		$sql = "DELETE FROM ".$this->db->prefix()."proddeviso_change_impact WHERE fk_change_request = ".((int) $this->id);
		$this->db->query($sql);
		
		$sql = "DELETE FROM ".$this->db->prefix()."proddeviso_change_phase WHERE fk_change_request = ".((int) $this->id);
		$this->db->query($sql);

		return $this->deleteCommon($user, $notrigger);
	}

	/**
	 * Return the next reference that is not already used
	 *
	 * @return     string      Next reference
	 */
	public function getNextNumRef()
	{
		global $conf;

		$mask = getDolGlobalString('PRODDEVISO_CHANGEREQUEST_ADDON', 'mod_changerequest_standard');
		
		if ($mask == 'mod_changerequest_standard' || !$mask) {
			// Default numbering pattern: CHG2501-0001
			$yearmonth = dol_print_date($this->date_creation, "%y%m");
			
			// Find max number for this year-month
			$sql = "SELECT MAX(CAST(SUBSTRING(ref, -4) AS UNSIGNED)) as maxnum";
			$sql .= " FROM ".$this->db->prefix().$this->table_element;
			$sql .= " WHERE entity IN (".getEntity($this->element).")";
			$sql .= " AND ref LIKE 'CHG".$yearmonth."-%'";
			
			$resql = $this->db->query($sql);
			if ($resql) {
				$obj = $this->db->fetch_object($resql);
				$max = ($obj->maxnum ? $obj->maxnum : 0);
				$num = $max + 1;
				$ref = 'CHG'.$yearmonth.'-'.sprintf('%04d', $num);
			} else {
				$ref = 'CHG'.$yearmonth.'-0001';
			}
		}

		return $ref;
	}

	/**
	 * Create 8 phase instances for this change request
	 *
	 * @return int  0 < if KO, >0 if OK
	 */
	protected function createPhaseInstances()
	{
		global $conf;

		$phases = array(
			array('name' => 'Change Request Submission', 'order' => 1),
			array('name' => 'Initial Review', 'order' => 2),
			array('name' => 'Impact Assessment', 'order' => 3),
			array('name' => 'Department Reviews', 'order' => 4),
			array('name' => 'CCB Decision', 'order' => 5),
			array('name' => 'Implementation', 'order' => 6),
			array('name' => 'Verification', 'order' => 7),
			array('name' => 'Closure', 'order' => 8),
		);

		foreach ($phases as $phase) {
			$sql = "INSERT INTO ".$this->db->prefix()."proddeviso_change_phase";
			$sql .= " (entity, fk_change_request, phase_name, phase_order, status, date_creation)";
			$sql .= " VALUES (".$conf->entity.", ".$this->id.", '".$this->db->escape($phase['name'])."', ".$phase['order'].", 0, '".$this->db->idate(dol_now())."')";
			
			$result = $this->db->query($sql);
			if (!$result) {
				return -1;
			}
		}

		return 1;
	}

	/**
	 * Get all phases for this change request
	 *
	 * @return array Array of phases
	 */
	public function getPhases()
	{
		$phases = array();

		$sql = "SELECT rowid, phase_name, phase_order, status, fk_user_assigned, start_date, completed_date, comments";
		$sql .= " FROM ".$this->db->prefix()."proddeviso_change_phase";
		$sql .= " WHERE fk_change_request = ".((int) $this->id);
		$sql .= " ORDER BY phase_order ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$phases[] = array(
					'id' => $obj->rowid,
					'name' => $obj->phase_name,
					'order' => $obj->phase_order,
					'status' => $obj->status,
					'fk_user_assigned' => $obj->fk_user_assigned,
					'start_date' => $obj->start_date,
					'completed_date' => $obj->completed_date,
					'comments' => $obj->comments
				);
				$i++;
			}
		}

		return $phases;
	}

	/**
	 * Get all department reviews for this change request
	 *
	 * @return array Array of reviews
	 */
	public function getReviews()
	{
		$reviews = array();

		$sql = "SELECT rowid, department_name, fk_user_reviewer, external_reviewer_name, external_reviewer_email,";
		$sql .= " review_status, comments, review_date, fk_user_signature, signature_date";
		$sql .= " FROM ".$this->db->prefix()."proddeviso_change_review";
		$sql .= " WHERE fk_change_request = ".((int) $this->id);
		$sql .= " ORDER BY department_name ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$reviews[] = array(
					'id' => $obj->rowid,
					'department' => $obj->department_name,
					'fk_user_reviewer' => $obj->fk_user_reviewer,
					'external_reviewer_name' => $obj->external_reviewer_name,
					'external_reviewer_email' => $obj->external_reviewer_email,
					'status' => $obj->review_status,
					'comments' => $obj->comments,
					'review_date' => $obj->review_date,
					'fk_user_signature' => $obj->fk_user_signature,
					'signature_date' => $obj->signature_date
				);
				$i++;
			}
		}

		return $reviews;
	}

	/**
	 * Get impact analysis entries for this change request
	 *
	 * @return array Array of impacts
	 */
	public function getImpacts()
	{
		$impacts = array();

		$sql = "SELECT rowid, impact_area, risk_level, description, mitigation";
		$sql .= " FROM ".$this->db->prefix()."proddeviso_change_impact";
		$sql .= " WHERE fk_change_request = ".((int) $this->id);
		$sql .= " ORDER BY risk_level DESC, impact_area ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$impacts[] = array(
					'id' => $obj->rowid,
					'area' => $obj->impact_area,
					'risk_level' => $obj->risk_level,
					'description' => $obj->description,
					'mitigation' => $obj->mitigation
				);
				$i++;
			}
		}

		return $impacts;
	}

	/**
	 * Advance to next phase in workflow
	 *
	 * @param User $user User
	 * @return int 0 < if KO, >0 if OK
	 */
	public function advancePhase(User $user)
	{
		$phases = array(
			self::PHASE_SUBMISSION,
			self::PHASE_INITIAL_REVIEW,
			self::PHASE_IMPACT_ASSESSMENT,
			self::PHASE_DEPARTMENT_REVIEWS,
			self::PHASE_CCB_DECISION,
			self::PHASE_IMPLEMENTATION,
			self::PHASE_VERIFICATION,
			self::PHASE_CLOSURE
		);

		$current_key = array_search($this->current_phase, $phases);
		if ($current_key !== false && $current_key < count($phases) - 1) {
			$this->current_phase = $phases[$current_key + 1];
			return $this->update($user);
		}

		return -1;
	}

	/**
	 * Get label of status
	 *
	 * @param  int		$mode          0=long label, 1=short label, 2=Picto + short label, 3=Picto, 4=Picto + long label, 5=Short label + Picto, 6=Long label + Picto
	 * @return	string 			       Label of status
	 */
	public function LibStatut($mode = 0)
	{
		return $this->LibStatus($this->status, $mode);
	}

	// phpcs:disable PEAR.NamingConventions.ValidFunctionName.ScopeNotCamelCaps
	/**
	 * Return the label of a given status
	 *
	 * @param  int		$status        Id status
	 * @param  int		$mode          0=long label, 1=short label, 2=Picto + short label, 3=Picto, 4=Picto + long label, 5=Short label + Picto, 6=Long label + Picto
	 * @return string 			       Label of status
	 */
	public function LibStatus($status, $mode = 0)
	{
		// phpcs:enable
		global $langs;

		$statusTypes = array(
			self::STATUS_DRAFT => 'status0',
			self::STATUS_SUBMITTED => 'status1',
			self::STATUS_UNDER_REVIEW => 'status3',
			self::STATUS_APPROVED => 'status4',
			self::STATUS_REJECTED => 'status8',
			self::STATUS_ON_HOLD => 'status5',
			self::STATUS_IMPLEMENTED => 'status6',
		);

		$statusLabels = array(
			self::STATUS_DRAFT => $langs->trans('Draft'),
			self::STATUS_SUBMITTED => $langs->trans('Submitted'),
			self::STATUS_UNDER_REVIEW => $langs->trans('UnderReview'),
			self::STATUS_APPROVED => $langs->trans('Approved'),
			self::STATUS_REJECTED => $langs->trans('Rejected'),
			self::STATUS_ON_HOLD => $langs->trans('OnHold'),
			self::STATUS_IMPLEMENTED => $langs->trans('Implemented'),
		);

		$statusType = $statusTypes[$status] ?? 'status0';
		$statusLabel = $statusLabels[$status] ?? '';

		return dolGetStatus($statusLabel, $statusLabel, '', $statusType, $mode);
	}

	/**
	 * Create tasks from templates for this change request
	 *
	 * @param	User	$user		User that creates
	 * @return	int					<0 if KO, number of tasks created if OK
	 */
	public function createTasksFromTemplate(User $user)
	{
		global $conf;
		
		require_once __DIR__ . '/change_task.class.php';
		
		// First, get phase IDs for this change request
		$phase_ids = array();
		$sql_phases = "SELECT rowid, phase_name FROM ".MAIN_DB_PREFIX."proddeviso_change_phase";
		$sql_phases .= " WHERE fk_change_request = ".((int) $this->id);
		$resql_phases = $this->db->query($sql_phases);
		if ($resql_phases) {
			while ($obj_phase = $this->db->fetch_object($resql_phases)) {
				$phase_ids[$obj_phase->phase_name] = $obj_phase->rowid;
			}
			$this->db->free($resql_phases);
		} else {
			$this->error = "Unable to fetch change phases";
			return -1;
		}
		
		// Get all active task templates for change management
		$sql = "SELECT t.rowid, t.phase_name, t.task_order, t.task_name, t.description";
		$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template as t";
		$sql .= " WHERE t.entity IN (".getEntity('proddeviso').")";
		$sql .= " AND t.is_active = 1";
		$sql .= " ORDER BY";
		// Manual ordering by phase sequence
		$sql .= " CASE t.phase_name";
		$sql .= " WHEN 'Change Submission' THEN 1";
		$sql .= " WHEN 'Initial Review' THEN 2";
		$sql .= " WHEN 'Impact Assessment' THEN 3";
		$sql .= " WHEN 'Department Reviews' THEN 4";
		$sql .= " WHEN 'CCB Decision' THEN 5";
		$sql .= " WHEN 'Implementation' THEN 6";
		$sql .= " WHEN 'Verification' THEN 7";
		$sql .= " WHEN 'Closure' THEN 8";
		$sql .= " ELSE 9 END ASC,";
		$sql .= " t.task_order ASC";
		
		$resql = $this->db->query($sql);
		if (!$resql) {
			$this->error = $this->db->lasterror();
			return -1;
		}
		
		$tasks_created = 0;
		$num = $this->db->num_rows($resql);
		
		for ($i = 0; $i < $num; $i++) {
			$obj = $this->db->fetch_object($resql);
			
			// Get the phase ID for this task
			if (!isset($phase_ids[$obj->phase_name])) {
				$this->error = "Phase not found: ".$obj->phase_name;
				$this->db->free($resql);
				return -1;
			}
			
			$task = new ChangeTask($this->db);
			$task->fk_change_request = $this->id;
			$task->fk_change_phase = $phase_ids[$obj->phase_name];
			$task->task_order = $obj->task_order;
			$task->task_name = $obj->task_name;
			$task->description = $obj->description;
			$task->status = 0; // Not started
			$task->progress_percent = 0;
			$task->entity = $conf->entity;
			
			$result = $task->create($user, 1); // 1 = no trigger
			if ($result < 0) {
				$this->error = $task->error;
				$this->errors = $task->errors;
				$this->db->free($resql);
				return -1;
			}
			$tasks_created++;
		}
		
		$this->db->free($resql);
		return $tasks_created;
	}
}
