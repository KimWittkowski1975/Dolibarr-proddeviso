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
 * \file    core/triggers/interface_99_modProdDevISO_ProdDevISOTriggers.class.php
 * \ingroup proddeviso
 * \brief   Trigger file for ProdDevISO module - Email notifications
 */

require_once DOL_DOCUMENT_ROOT.'/core/triggers/dolibarrtriggers.class.php';

/**
 * Class of triggers for ProdDevISO module
 */
class InterfaceProdDevISOTriggers extends DolibarrTriggers
{
	/**
	 * Constructor
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		parent::__construct($db);
		$this->family = "proddeviso";
		$this->description = "ProdDevISO triggers for email notifications";
		$this->version = '1.0';
		$this->picto = 'proddeviso@proddeviso';
	}

	/**
	 * Function called when a Dolibarr business event is done.
	 *
	 * @param string 		$action 	Event action code
	 * @param CommonObject 	$object 	Object
	 * @param User 			$user 		Object user
	 * @param Translate 	$langs 		Object langs
	 * @param Conf 			$conf 		Object conf
	 * @return int              		Return integer <0 if KO, 0 if no triggered ran, >0 if OK
	 */
	public function runTrigger($action, $object, User $user, Translate $langs, Conf $conf)
	{
		if (!isModEnabled('proddeviso')) {
			return 0;
		}

		dol_syslog("Trigger '".$this->name."' for action '$action' launched by ".__FILE__.". id=".$object->id);

		switch ($action) {
			case 'DEVTASK_CREATE':
			case 'DEVTASK_MODIFY':
				// Check if assignment changed for MODIFY
				if ($action == 'DEVTASK_MODIFY' && $object->oldcopy) {
					if ($object->fk_user_assigned == $object->oldcopy->fk_user_assigned &&
						$object->external_user_email == $object->oldcopy->external_user_email) {
						return 0; // No assignment change
					}
				}
				return $this->sendTaskAssignmentEmail($object, $user, $langs, $conf);
				
			case 'DEVTASK_SIGN':
				return $this->sendTaskSignedEmail($object, $user, $langs, $conf);
				
			default:
				break;
		}

		return 0;
	}

	/**
	 * Send email when task is assigned
	 *
	 * @param  DevTask   $task   Task object
	 * @param  User      $user   User
	 * @param  Translate $langs  Lang
	 * @param  Conf      $conf   Conf
	 * @return int               <0 if KO, >0 if OK
	 */
	protected function sendTaskAssignmentEmail($task, $user, $langs, $conf)
	{
		global $dolibarr_main_url_root;
		
		dol_include_once('/proddeviso/class/dev_project.class.php');
		
		// Load project
		$project = new DevProject($this->db);
		if ($task->fk_project > 0) {
			$project->fetch($task->fk_project);
		}
		
		// Determine recipient
		$to_email = '';
		$to_name = '';
		
		if ($task->fk_user_assigned > 0) {
			$assigned_user = new User($this->db);
			$assigned_user->fetch($task->fk_user_assigned);
			$to_email = $assigned_user->email;
			$to_name = $assigned_user->getFullName($langs);
		} elseif (!empty($task->external_user_email)) {
			$to_email = $task->external_user_email;
			$to_name = !empty($task->external_user_name) ? $task->external_user_name : $task->external_user_email;
		}
		
		if (empty($to_email)) {
			dol_syslog("No email address for task assignment notification", LOG_WARNING);
			return 0;
		}
		
		$from = getDolGlobalString('MAIN_MAIL_EMAIL_FROM');
		if (empty($from)) {
			$from = 'noreply@'.$_SERVER['SERVER_NAME'];
		}
		
		$langs->load('proddeviso@proddeviso');
		
		$subject = '['.$conf->global->MAIN_INFO_SOCIETE_NOM.'] Task Assigned: '.$task->task_name;
		$task_url = $dolibarr_main_url_root.'/custom/proddeviso/dev_task_card.php?id='.$task->id;
		
		$message = "Dear ".$to_name.",\n\n";
		$message .= "You have been assigned to the following task:\n\n";
		$message .= "Project: ".$project->ref.' - '.$project->label."\n";
		$message .= "Task: ".$task->task_name."\n";
		if (!empty($task->description)) {
			$message .= "Description: ".dol_trunc(strip_tags($task->description), 200)."\n";
		}
		if ($task->due_date) {
			$message .= "Due Date: ".dol_print_date($task->due_date, 'day')."\n";
		}
		$message .= "\nView task details: ".$task_url."\n\n";
		$message .= "Best regards,\n".$conf->global->MAIN_INFO_SOCIETE_NOM;
		
		require_once DOL_DOCUMENT_ROOT.'/core/class/CMailFile.class.php';
		$mailfile = new CMailFile($subject, $to_email, $from, $message);
		
		$result = $mailfile->sendfile();
		if ($result) {
			dol_syslog("Task assignment email sent to ".$to_email, LOG_INFO);
			return 1;
		} else {
			dol_syslog("Failed to send task assignment email to ".$to_email, LOG_ERR);
			return -1;
		}
	}

	/**
	 * Send email when task is signed/completed
	 *
	 * @param  DevTask   $task   Task object
	 * @param  User      $user   User
	 * @param  Translate $langs  Lang
	 * @param  Conf      $conf   Conf
	 * @return int               <0 if KO, >0 if OK
	 */
	protected function sendTaskSignedEmail($task, $user, $langs, $conf)
	{
		global $dolibarr_main_url_root;
		
		dol_include_once('/proddeviso/class/dev_project.class.php');
		
		$project = new DevProject($this->db);
		if ($task->fk_project > 0) {
			$project->fetch($task->fk_project);
		}
		
		$responsible_user = new User($this->db);
		if ($project->fk_user_responsible > 0) {
			$responsible_user->fetch($project->fk_user_responsible);
		}
		
		if (empty($responsible_user->email)) {
			dol_syslog("No email for project responsible", LOG_WARNING);
			return 0;
		}
		
		$from = getDolGlobalString('MAIN_MAIL_EMAIL_FROM');
		if (empty($from)) {
			$from = 'noreply@'.$_SERVER['SERVER_NAME'];
		}
		
		$langs->load('proddeviso@proddeviso');
		
		$subject = '['.$conf->global->MAIN_INFO_SOCIETE_NOM.'] Task Completed: '.$task->task_name;
		$task_url = $dolibarr_main_url_root.'/custom/proddeviso/dev_task_card.php?id='.$task->id;
		$project_url = $dolibarr_main_url_root.'/custom/proddeviso/dev_project_card.php?id='.$project->id;
		
		$message = "Dear ".$responsible_user->getFullName($langs).",\n\n";
		$message .= "A task has been completed:\n\n";
		$message .= "Project: ".$project->ref.' - '.$project->label."\n";
		$message .= "Task: ".$task->task_name."\n";
		$message .= "Signed by: ".$user->getFullName($langs)."\n";
		$message .= "Signature Date: ".dol_print_date($task->signature_date, 'dayhour')."\n\n";
		$message .= "View task: ".$task_url."\n";
		$message .= "View project: ".$project_url."\n\n";
		$message .= "Best regards,\n".$conf->global->MAIN_INFO_SOCIETE_NOM;
		
		require_once DOL_DOCUMENT_ROOT.'/core/class/CMailFile.class.php';
		$mailfile = new CMailFile($subject, $responsible_user->email, $from, $message);
		
		$result = $mailfile->sendfile();
		if ($result) {
			dol_syslog("Task signed notification sent to ".$responsible_user->email, LOG_INFO);
			return 1;
		} else {
			dol_syslog("Failed to send task signed notification", LOG_ERR);
			return -1;
		}
	}
}
