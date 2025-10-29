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
 * \file       class/change_review.class.php
 * \ingroup    proddeviso
 * \brief      Class file for department reviews of change requests
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/commonobject.class.php';

/**
 * Class for ChangeReview
 */
class ChangeReview extends CommonObject
{
	/**
	 * @var string ID to identify managed object
	 */
	public $element = 'change_review';

	/**
	 * @var string Name of table without prefix where object is stored
	 */
	public $table_element = 'proddeviso_change_review';

	/**
	 * @var int  Does this object support multicompany module ?
	 * 0=No test on entity, 1=Test with field entity, 'field@table'=Test with link by field@table
	 */
	public $ismultientitymanaged = 1;

	/**
	 * @var int  Does object support extrafields ? 0=No, 1=Yes
	 */
	public $isextrafieldmanaged = 0;

	/**
	 * @var string String with name of icon for changereview. Must be the part after the 'object_' into object_changereview.png
	 */
	public $picto = 'generic';

	const STATUS_PENDING = 0;
	const STATUS_APPROVED = 1;
	const STATUS_REJECTED = 2;
	const STATUS_COMMENT = 3;

	/**
	 * @var array  Array with all fields and their property. Do not use it as a static var. It may be modified by constructor.
	 */
	public $fields = array(
		'rowid' => array('type'=>'integer', 'label'=>'TechnicalID', 'enabled'=>'1', 'position'=>1, 'notnull'=>1, 'visible'=>0, 'noteditable'=>'1', 'index'=>1, 'css'=>'left', 'comment'=>"Id"),
		'entity' => array('type'=>'integer', 'label'=>'Entity', 'enabled'=>'1', 'position'=>5, 'notnull'=>1, 'visible'=>0, 'index'=>1),
		'fk_change_request' => array('type'=>'integer:ChangeRequest:proddeviso/class/change_request.class.php', 'label'=>'ChangeRequest', 'enabled'=>'1', 'position'=>10, 'notnull'=>1, 'visible'=>1, 'index'=>1),
		'department_name' => array('type'=>'varchar(100)', 'label'=>'Department', 'enabled'=>'1', 'position'=>20, 'notnull'=>1, 'visible'=>1),
		'fk_user_reviewer' => array('type'=>'integer:User:user/class/user.class.php', 'label'=>'Reviewer', 'enabled'=>'1', 'position'=>30, 'notnull'=>0, 'visible'=>1),
		'external_reviewer_name' => array('type'=>'varchar(255)', 'label'=>'ExternalReviewerName', 'enabled'=>'1', 'position'=>35, 'notnull'=>0, 'visible'=>1),
		'external_reviewer_email' => array('type'=>'varchar(255)', 'label'=>'ExternalReviewerEmail', 'enabled'=>'1', 'position'=>36, 'notnull'=>0, 'visible'=>1),
		'review_status' => array('type'=>'integer', 'label'=>'ReviewStatus', 'enabled'=>'1', 'position'=>40, 'notnull'=>1, 'visible'=>1, 'default'=>'0', 'index'=>1, 'arrayofkeyval'=>array('0'=>'Pending', '1'=>'Approved', '2'=>'Rejected', '3'=>'Comment')),
		'comments' => array('type'=>'text', 'label'=>'Comments', 'enabled'=>'1', 'position'=>50, 'notnull'=>0, 'visible'=>3),
		'review_date' => array('type'=>'datetime', 'label'=>'ReviewDate', 'enabled'=>'1', 'position'=>60, 'notnull'=>0, 'visible'=>1),
		'fk_user_signature' => array('type'=>'integer:User:user/class/user.class.php', 'label'=>'SignedBy', 'enabled'=>'1', 'position'=>70, 'notnull'=>0, 'visible'=>1),
		'signature_date' => array('type'=>'datetime', 'label'=>'SignatureDate', 'enabled'=>'1', 'position'=>75, 'notnull'=>0, 'visible'=>1),
		'date_creation' => array('type'=>'datetime', 'label'=>'DateCreation', 'enabled'=>'1', 'position'=>500, 'notnull'=>1, 'visible'=>-2),
		'tms' => array('type'=>'timestamp', 'label'=>'DateModification', 'enabled'=>'1', 'position'=>501, 'notnull'=>0, 'visible'=>-2),
	);

	public $rowid;
	public $entity;
	public $fk_change_request;
	public $department_name;
	public $fk_user_reviewer;
	public $external_reviewer_name;
	public $external_reviewer_email;
	public $review_status;
	public $comments;
	public $review_date;
	public $fk_user_signature;
	public $signature_date;
	public $date_creation;
	public $tms;

	/**
	 * Constructor
	 *
	 * @param DoliDb $db Database handler
	 */
	public function __construct(DoliDB $db)
	{
		global $conf;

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

		$this->entity = ((int) $conf->entity);
		
		if (empty($this->date_creation)) {
			$this->date_creation = dol_now();
		}

		return $this->createCommon($user, $notrigger);
	}

	/**
	 * Load object in memory from the database
	 *
	 * @param int    $id   Id object
	 * @param string $ref  Ref (not used here)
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
		return $this->deleteCommon($user, $notrigger);
	}

	/**
	 * Approve review
	 *
	 * @param User   $user           User who approves
	 * @param string $comments       Comments
	 * @param bool   $notrigger      Disable triggers
	 * @return int                   0 < if KO, >0 if OK
	 */
	public function approve(User $user, $comments = '', $notrigger = false)
	{
		global $langs;

		$this->db->begin();

		$this->review_status = self::STATUS_APPROVED;
		$this->comments = $comments;
		$this->review_date = dol_now();
		$this->fk_user_signature = $user->id;
		$this->signature_date = dol_now();

		$result = $this->update($user, $notrigger);

		if ($result > 0) {
			$this->db->commit();
			return $result;
		} else {
			$this->db->rollback();
			return -1;
		}
	}

	/**
	 * Reject review
	 *
	 * @param User   $user           User who rejects
	 * @param string $comments       Rejection reason
	 * @param bool   $notrigger      Disable triggers
	 * @return int                   0 < if KO, >0 if OK
	 */
	public function reject(User $user, $comments = '', $notrigger = false)
	{
		global $langs;

		if (empty($comments)) {
			$this->error = $langs->trans('RejectionReasonRequired');
			return -1;
		}

		$this->db->begin();

		$this->review_status = self::STATUS_REJECTED;
		$this->comments = $comments;
		$this->review_date = dol_now();
		$this->fk_user_signature = $user->id;
		$this->signature_date = dol_now();

		$result = $this->update($user, $notrigger);

		if ($result > 0) {
			$this->db->commit();
			return $result;
		} else {
			$this->db->rollback();
			return -1;
		}
	}

	/**
	 * Add comment without approval/rejection
	 *
	 * @param User   $user           User who comments
	 * @param string $comments       Comments
	 * @param bool   $notrigger      Disable triggers
	 * @return int                   0 < if KO, >0 if OK
	 */
	public function addComment(User $user, $comments = '', $notrigger = false)
	{
		global $langs;

		if (empty($comments)) {
			$this->error = $langs->trans('CommentRequired');
			return -1;
		}

		$this->db->begin();

		$this->review_status = self::STATUS_COMMENT;
		$this->comments = $comments;
		$this->review_date = dol_now();

		$result = $this->update($user, $notrigger);

		if ($result > 0) {
			$this->db->commit();
			return $result;
		} else {
			$this->db->rollback();
			return -1;
		}
	}

	/**
	 * Get reviews for a change request
	 *
	 * @param int $fk_change_request ID of change request
	 * @return array                  Array of ChangeReview objects
	 */
	public function getReviewsByChangeRequest($fk_change_request)
	{
		$reviews = array();

		$sql = "SELECT rowid FROM ".$this->db->prefix().$this->table_element;
		$sql .= " WHERE fk_change_request = ".((int) $fk_change_request);
		$sql .= " ORDER BY department_name ASC";

		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				if ($obj) {
					$review = new ChangeReview($this->db);
					$review->fetch($obj->rowid);
					$reviews[] = $review;
				}
				$i++;
			}
			$this->db->free($resql);
		}

		return $reviews;
	}

	/**
	 * Get review statistics for a change request
	 *
	 * @param int $fk_change_request ID of change request
	 * @return array                  Array with counts: total, pending, approved, rejected, comment
	 */
	public function getReviewStats($fk_change_request)
	{
		$stats = array(
			'total' => 0,
			'pending' => 0,
			'approved' => 0,
			'rejected' => 0,
			'comment' => 0
		);

		$sql = "SELECT review_status, COUNT(*) as cnt FROM ".$this->db->prefix().$this->table_element;
		$sql .= " WHERE fk_change_request = ".((int) $fk_change_request);
		$sql .= " GROUP BY review_status";

		$resql = $this->db->query($sql);
		if ($resql) {
			while ($obj = $this->db->fetch_object($resql)) {
				$stats['total']++;
				switch ($obj->review_status) {
					case self::STATUS_PENDING:
						$stats['pending'] = $obj->cnt;
						break;
					case self::STATUS_APPROVED:
						$stats['approved'] = $obj->cnt;
						break;
					case self::STATUS_REJECTED:
						$stats['rejected'] = $obj->cnt;
						break;
					case self::STATUS_COMMENT:
						$stats['comment'] = $obj->cnt;
						break;
				}
			}
			$this->db->free($resql);
		}

		return $stats;
	}

	/**
	 * Check if all reviews are complete (approved or rejected)
	 *
	 * @param int $fk_change_request ID of change request
	 * @return bool                   True if all complete, false otherwise
	 */
	public function areAllReviewsComplete($fk_change_request)
	{
		$sql = "SELECT COUNT(*) as cnt FROM ".$this->db->prefix().$this->table_element;
		$sql .= " WHERE fk_change_request = ".((int) $fk_change_request);
		$sql .= " AND review_status = ".self::STATUS_PENDING;

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);
			return ($obj->cnt == 0);
		}

		return false;
	}

	/**
	 * Check if any review was rejected
	 *
	 * @param int $fk_change_request ID of change request
	 * @return bool                   True if any rejected, false otherwise
	 */
	public function hasRejectedReviews($fk_change_request)
	{
		$sql = "SELECT COUNT(*) as cnt FROM ".$this->db->prefix().$this->table_element;
		$sql .= " WHERE fk_change_request = ".((int) $fk_change_request);
		$sql .= " AND review_status = ".self::STATUS_REJECTED;

		$resql = $this->db->query($sql);
		if ($resql) {
			$obj = $this->db->fetch_object($resql);
			$this->db->free($resql);
			return ($obj->cnt > 0);
		}

		return false;
	}

	/**
	 * Get reviewer name (internal or external)
	 *
	 * @return string Reviewer name
	 */
	public function getReviewerName()
	{
		if ($this->fk_user_reviewer > 0) {
			require_once DOL_DOCUMENT_ROOT.'/user/class/user.class.php';
			$user = new User($this->db);
			if ($user->fetch($this->fk_user_reviewer) > 0) {
				return $user->getFullName($langs);
			}
		} elseif (!empty($this->external_reviewer_name)) {
			return $this->external_reviewer_name;
		}
		return '';
	}

	/**
	 * Get reviewer email (internal or external)
	 *
	 * @return string Reviewer email
	 */
	public function getReviewerEmail()
	{
		if ($this->fk_user_reviewer > 0) {
			require_once DOL_DOCUMENT_ROOT.'/user/class/user.class.php';
			$user = new User($this->db);
			if ($user->fetch($this->fk_user_reviewer) > 0) {
				return $user->email;
			}
		} elseif (!empty($this->external_reviewer_email)) {
			return $this->external_reviewer_email;
		}
		return '';
	}

	/**
	 * Return the status label
	 *
	 * @param  int		$mode          0=long label, 1=short label, 2=Picto + short label, 3=Picto, 4=Picto + long label, 5=Short label + Picto, 6=Long label + Picto
	 * @return string 			       Label of status
	 */
	public function getLibStatut($mode = 0)
	{
		return $this->LibStatut($this->review_status, $mode);
	}

	/**
	 * Return the status
	 *
	 * @param  int		$status        Id status
	 * @param  int		$mode          0=long label, 1=short label, 2=Picto + short label, 3=Picto, 4=Picto + long label, 5=Short label + Picto, 6=Long label + Picto
	 * @return string 			       Label of status
	 */
	public function LibStatut($status, $mode = 0)
	{
		if (empty($this->labelStatus) || empty($this->labelStatusShort)) {
			global $langs;
			$this->labelStatus[self::STATUS_PENDING] = $langs->transnoentitiesnoconv('Pending');
			$this->labelStatus[self::STATUS_APPROVED] = $langs->transnoentitiesnoconv('Approved');
			$this->labelStatus[self::STATUS_REJECTED] = $langs->transnoentitiesnoconv('Rejected');
			$this->labelStatus[self::STATUS_COMMENT] = $langs->transnoentitiesnoconv('Comment');
			$this->labelStatusShort[self::STATUS_PENDING] = $langs->transnoentitiesnoconv('Pending');
			$this->labelStatusShort[self::STATUS_APPROVED] = $langs->transnoentitiesnoconv('Approved');
			$this->labelStatusShort[self::STATUS_REJECTED] = $langs->transnoentitiesnoconv('Rejected');
			$this->labelStatusShort[self::STATUS_COMMENT] = $langs->transnoentitiesnoconv('Comment');
		}

		$statusType = 'status4';
		if ($status == self::STATUS_APPROVED) {
			$statusType = 'status4';
		} elseif ($status == self::STATUS_REJECTED) {
			$statusType = 'status8';
		} elseif ($status == self::STATUS_COMMENT) {
			$statusType = 'status1';
		} elseif ($status == self::STATUS_PENDING) {
			$statusType = 'status3';
		}

		return dolGetStatus($this->labelStatus[$status], $this->labelStatusShort[$status], '', $statusType, $mode);
	}
}
