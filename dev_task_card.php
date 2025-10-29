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
 * \file       dev_task_card.php
 * \ingroup    proddeviso
 * \brief      Page to show/edit dev task card
 */

// Load Dolibarr environment
$res = 0;
if (!$res && file_exists("../main.inc.php")) {
	$res = @include "../main.inc.php";
}
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = @include "../../../main.inc.php";
}
if (!$res) {
	die("Include of main fails");
}

require_once DOL_DOCUMENT_ROOT.'/core/class/html.formfile.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.formprojet.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/date.lib.php';
require_once DOL_DOCUMENT_ROOT.'/user/class/user.class.php';
dol_include_once('/proddeviso/class/dev_task.class.php');
dol_include_once('/proddeviso/class/dev_project.class.php');
dol_include_once('/proddeviso/class/dev_phase.class.php');

// Load translation files
$langs->loadLangs(array("proddeviso@proddeviso", "other"));

// Get parameters
$id = GETPOST('id', 'int');
$ref = GETPOST('ref', 'alpha');
$action = GETPOST('action', 'aZ09');
$confirm = GETPOST('confirm', 'alpha');
$cancel = GETPOST('cancel', 'alpha');
$backtopage = GETPOST('backtopage', 'alpha');
$project_id = GETPOST('project_id', 'int');
$phase_id = GETPOST('phase_id', 'int');

// Initialize objects
$object = new DevTask($db);
$project = new DevProject($db);
$phase = new DevPhase($db);
$extrafields = new ExtraFields($db);
$form = new Form($db);
$formfile = new FormFile($db);
$formproject = new FormProjets($db);

// Fetch extrafields
$extrafields->fetch_name_optionals_label($object->table_element);

// Security check
$permissiontoread = $user->hasRight('proddeviso', 'proddeviso', 'read');
$permissiontoadd = $user->hasRight('proddeviso', 'proddeviso', 'write');
$permissiontodelete = $user->hasRight('proddeviso', 'proddeviso', 'delete');

if (!$permissiontoread) {
	accessforbidden();
}

// Load object
if ($id > 0 || !empty($ref)) {
	$result = $object->fetch($id, $ref);
	if ($result > 0 && $object->fk_project) {
		$project->fetch($object->fk_project);
		if ($object->fk_phase) {
			$phase->fetch($object->fk_phase);
		}
	}
}

/*
 * Actions
 */

$parameters = array();
$reshook = $hookmanager->executeHooks('doActions', $parameters, $object, $action);
if ($reshook < 0) {
	setEventMessages($hookmanager->error, $hookmanager->errors, 'errors');
}

if (empty($reshook)) {
	$error = 0;

	// Cancel
	if ($cancel) {
		if (!empty($backtopage)) {
			header("Location: ".$backtopage);
			exit;
		} elseif ($object->fk_project) {
			header("Location: ".dol_buildpath('/custom/proddeviso/dev_project_card.php', 1).'?id='.$object->fk_project);
			exit;
		} else {
			header("Location: ".dol_buildpath('/custom/proddeviso/dev_project_list.php', 1));
			exit;
		}
	}

	// Action create
	if ($action == 'add' && $permissiontoadd) {
		$object->fk_project = GETPOST('project_id', 'int');
		$object->fk_phase = GETPOST('phase_id', 'int');
		$object->task_name = GETPOST('task_name', 'alpha');
		$object->description = GETPOST('description', 'restricthtml');
		$object->task_order = GETPOST('task_order', 'int');
		
		// User assignment
		$assign_type = GETPOST('assign_type', 'alpha');
		if ($assign_type == 'internal') {
			$object->fk_user_assigned = GETPOST('fk_user_assigned', 'int');
			$object->external_user_name = null;
			$object->external_user_email = null;
		} else {
			$object->fk_user_assigned = null;
			$object->external_user_name = GETPOST('external_user_name', 'alpha');
			$object->external_user_email = GETPOST('external_user_email', 'alpha');
		}
		
		$object->status = 0;
		$object->date_creation = dol_now();

		if (!$error) {
			$result = $object->create($user);
			if ($result > 0) {
				header("Location: ".$_SERVER["PHP_SELF"].'?id='.$result);
				exit;
			} else {
				setEventMessages($object->error, $object->errors, 'errors');
				$action = 'create';
			}
		}
	}

	// Action to update one extrafield only
	if ($action == 'update_extras' && $permissiontoadd) {
		$object->fetch($id);
		$object->oldcopy = dol_clone($object, 2);
		
		$attribute = GETPOST('attribute', 'restricthtml');
		
		// Get value from POST and set it
		$ret = $extrafields->setOptionalsFromPost(null, $object, $attribute);
		if ($ret < 0) {
			$error++;
			setEventMessages($extrafields->error, $extrafields->errors, 'errors');
		}
		
		if (!$error) {
			$result = $object->updateExtraField($attribute, 'PRODDEVISO_MODIFY');
			if ($result < 0) {
				setEventMessages($object->error, $object->errors, 'errors');
				$error++;
			}
		}
		
		if (!$error) {
			$action = '';
			setEventMessages($langs->trans("RecordSaved"), null, 'mesgs');
		} else {
			$action = 'edit_extras';
		}
	}

	// Action update
	if ($action == 'update' && $permissiontoadd) {
		$object->task_name = GETPOST('task_name', 'alpha');
		$object->description = GETPOST('description', 'restricthtml');
		$object->task_order = GETPOST('task_order', 'int');
		
		// User assignment
		$assign_type = GETPOST('assign_type', 'alpha');
		if ($assign_type == 'internal') {
			$object->fk_user_assigned = GETPOST('fk_user_assigned', 'int');
			$object->external_user_name = null;
			$object->external_user_email = null;
		} else {
			$object->fk_user_assigned = null;
			$object->external_user_name = GETPOST('external_user_name', 'alpha');
			$object->external_user_email = GETPOST('external_user_email', 'alpha');
		}

		// Fill array 'array_options' with extrafields
		$ret = $extrafields->setOptionalsFromPost(null, $object);
		if ($ret < 0) {
			$error++;
		}

		if (!$error) {
			$result = $object->update($user);
			if ($result > 0) {
				// Update extrafields
				$result = $object->insertExtraFields();
				if ($result < 0) {
					setEventMessages($object->error, $object->errors, 'errors');
				}
			}
			
			if ($result > 0) {
				header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
				exit;
			} else {
				setEventMessages($object->error, $object->errors, 'errors');
				$action = 'edit';
			}
		}
	}

	// Action delete
	if ($action == 'confirm_delete' && $confirm == 'yes' && $permissiontodelete) {
		$result = $object->delete($user);
		if ($result > 0) {
			header("Location: ".dol_buildpath('/custom/proddeviso/dev_project_card.php', 1).'?id='.$object->fk_project);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action sign task
	if ($action == 'sign' && $permissiontoadd) {
		$signature_name = GETPOST('signature_name', 'alpha');
		$signature_date = dol_mktime(GETPOST('signature_datehour', 'int'), GETPOST('signature_datemin', 'int'), 0, GETPOST('signature_datemonth', 'int'), GETPOST('signature_dateday', 'int'), GETPOST('signature_dateyear', 'int'));
		$signature_comment = GETPOST('signature_comment', 'restricthtml');
		
		$result = $object->sign($user, $signature_name, $signature_date, $signature_comment);
		if ($result > 0) {
			setEventMessages($langs->trans('TaskSigned'), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action update status
	if ($action == 'setstatus' && $permissiontoadd) {
		$newstatus = GETPOST('status', 'int');
		$result = $object->setStatus($user, $newstatus);
		if ($result > 0) {
			setEventMessages($langs->trans('StatusUpdated'), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action update progress
	if ($action == 'updateprogress' && $permissiontoadd) {
		$progress = GETPOST('progress_percent', 'int');
		if ($progress < 0) $progress = 0;
		if ($progress > 100) $progress = 100;
		
		$result = $object->updateProgress($user, $progress);
		if ($result > 0) {
			setEventMessages($langs->trans('ProgressUpdated'), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action update processing notes
	if ($action == 'updatenotes' && $permissiontoadd) {
		$notes = GETPOST('note_processing', 'restricthtml');
		$result = $object->updateProcessingNotes($user, $notes);
		if ($result > 0) {
			setEventMessages($langs->trans('NotesUpdated'), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action update progress and notes combined
	if ($action == 'updateprogressandnotes' && $permissiontoadd) {
		$progress = GETPOST('progress_percent', 'int');
		if ($progress < 0) $progress = 0;
		if ($progress > 100) $progress = 100;
		
		$notes = GETPOST('note_processing', 'restricthtml');
		
		// Update progress first
		$result1 = $object->updateProgress($user, $progress);
		// Update notes
		$result2 = $object->updateProcessingNotes($user, $notes);
		
		if ($result1 > 0 && $result2 > 0) {
			setEventMessages($langs->trans('ProgressAndNotesUpdated'), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
			exit;
		} else {
			if ($result1 <= 0) setEventMessages($object->error, $object->errors, 'errors');
			if ($result2 <= 0) setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action file upload
	if (GETPOST('sendit', 'alpha') && $permissiontoadd && !empty($conf->global->MAIN_UPLOAD_DOC)) {
		require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
		
		$project_ref = $project->ref ? $project->ref : 'project_'.$object->fk_project;
		$upload_dir = $conf->proddeviso->dir_output.'/'.$project_ref.'/task_'.$object->id;
		
		if (!is_dir($upload_dir)) {
			dol_mkdir($upload_dir);
		}
		
		// Check for upload errors
		if (!empty($_FILES['userfile']['error'])) {
			switch ($_FILES['userfile']['error']) {
				case UPLOAD_ERR_INI_SIZE:
				case UPLOAD_ERR_FORM_SIZE:
					$max_size = (!empty($conf->global->MAIN_UPLOAD_DOC) ? $conf->global->MAIN_UPLOAD_DOC : 2048);
					setEventMessages($langs->trans("ErrorFileSizeTooLarge").' (Max: '.$max_size.' KB)', null, 'errors');
					break;
				case UPLOAD_ERR_PARTIAL:
					setEventMessages($langs->trans("ErrorFilePartiallyUploaded"), null, 'errors');
					break;
				case UPLOAD_ERR_NO_FILE:
					setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("File")), null, 'errors');
					break;
				default:
					setEventMessages($langs->trans("ErrorFileNotUploaded").' (Error: '.$_FILES['userfile']['error'].')', null, 'errors');
			}
		} elseif (!empty($_FILES['userfile']['name']) && !empty($_FILES['userfile']['tmp_name'])) {
			$filename = dol_sanitizeFileName($_FILES['userfile']['name']);
			$destfile = $upload_dir.'/'.$filename;
			
			// Check if file already exists
			if (file_exists($destfile)) {
				setEventMessages($langs->trans("ErrorFileAlreadyExists"), null, 'errors');
			} else {
				// Use standard PHP move with proper error handling
				if (move_uploaded_file($_FILES['userfile']['tmp_name'], $destfile)) {
					@chmod($destfile, octdec($conf->global->MAIN_UMASK));
					setEventMessages($langs->trans("FileUploaded"), null, 'mesgs');
					header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
					exit;
				} else {
					setEventMessages($langs->trans("ErrorFileNotUploaded").' - Check permissions on: '.$upload_dir, null, 'errors');
				}
			}
		}
	}

	// Action file delete
	if ($action == 'delete_file' && GETPOST('file', 'alpha') && $permissiontoadd) {
		require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
		
		$project_ref = $project->ref ? $project->ref : 'project_'.$object->fk_project;
		$upload_dir = $conf->proddeviso->dir_output.'/'.$project_ref.'/task_'.$object->id;
		$file = $upload_dir.'/'.GETPOST('file', 'alpha');
		
		if (file_exists($file)) {
			if (dol_delete_file($file, 0, 0, 0, null, false, 0)) {
				setEventMessages($langs->trans("FileDeleted"), null, 'mesgs');
			} else {
				setEventMessages($langs->trans("ErrorFailedToDeleteFile"), null, 'errors');
			}
		} else {
			setEventMessages($langs->trans("ErrorFileNotFound"), null, 'errors');
		}
		
		header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
		exit;
	}
}

/*
 * View
 */

$title = $langs->trans("DevTask");
$help_url = '';
llxHeader('', $title, $help_url);

// Part to create
if ($action == 'create') {
	print load_fiche_titre($langs->trans("NewDevTask"), '', 'fa-tasks');

	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="add">';
	if ($backtopage) {
		print '<input type="hidden" name="backtopage" value="'.$backtopage.'">';
	}
	print '<input type="hidden" name="project_id" value="'.$project_id.'">';
	print '<input type="hidden" name="phase_id" value="'.$phase_id.'">';

	print dol_get_fiche_head();

	print '<table class="border centpercent tableforfieldcreate">'."\n";

	// Project (read-only if coming from project page)
	print '<tr><td class="fieldrequired titlefieldcreate">'.$langs->trans("Project").'</td><td>';
	if ($project_id > 0) {
		$project->fetch($project_id);
		print $project->getNomUrl(1);
		print '<input type="hidden" name="fk_project" value="'.$project_id.'">';
	} else {
		print $formproject->select_projects(-1, 0, 'fk_project', 0, 0, 1, 1, 0, 0, 0, '', 1);
	}
	print '</td></tr>';

	// Phase (read-only if coming from phase tab)
	print '<tr><td class="fieldrequired">'.$langs->trans("Phase").'</td><td>';
	if ($phase_id > 0) {
		$phase->fetch($phase_id);
		print $phase->phase_name;
		print '<input type="hidden" name="fk_phase" value="'.$phase_id.'">';
	} else {
		// Load all active ISO phases (they are templates, not project-specific)
		$sql = "SELECT rowid, phase_name FROM ".MAIN_DB_PREFIX."proddeviso_dev_phase";
		$sql .= " WHERE is_active = 1";
		$sql .= " ORDER BY phase_order ASC";
		$resql = $db->query($sql);
		if ($resql) {
			print '<select name="fk_phase" class="flat minwidth200" required>';
			print '<option value="">-- '.$langs->trans("SelectPhase").' --</option>';
			while ($obj = $db->fetch_object($resql)) {
				$selected = ($phase_id == $obj->rowid) ? ' selected' : '';
				print '<option value="'.$obj->rowid.'"'.$selected.'>'.$obj->phase_name.'</option>';
			}
			print '</select>';
		}
	}
	print '</td></tr>';

	// Task name
	print '<tr><td class="fieldrequired">'.$langs->trans("TaskName").'</td><td>';
	print '<input type="text" name="task_name" class="flat minwidth300" value="'.dol_escape_htmltag(GETPOST('task_name', 'alpha')).'" required>';
	print '</td></tr>';

	// Description
	print '<tr><td class="tdtop">'.$langs->trans("Description").'</td><td>';
	require_once DOL_DOCUMENT_ROOT.'/core/class/doleditor.class.php';
	$doleditor = new DolEditor('description', GETPOST('description', 'restricthtml'), '', 200, 'dolibarr_notes', '', false, true, getDolGlobalInt('FCKEDITOR_ENABLE_SOCIETE'), ROWS_4, '90%');
	$doleditor->Create();
	print '</td></tr>';

	// Task order
	print '<tr><td>'.$langs->trans("TaskOrder").'</td><td>';
	print '<input type="number" name="task_order" class="flat" value="'.dol_escape_htmltag(GETPOST('task_order', 'int')).'" min="1">';
	print '</td></tr>';

	// Assignment type
	print '<tr><td class="fieldrequired">'.$langs->trans("AssignmentType").'</td><td>';
	print '<input type="radio" name="assign_type" value="internal" id="assign_internal" checked> <label for="assign_internal">'.$langs->trans("InternalUser").'</label>';
	print ' &nbsp; ';
	print '<input type="radio" name="assign_type" value="external" id="assign_external"> <label for="assign_external">'.$langs->trans("ExternalUser").'</label>';
	print '</td></tr>';

	// Internal user assignment
	print '<tr id="row_internal_user"><td>'.$langs->trans("AssignedTo").'</td><td>';
	print $form->select_dolusers('', 'fk_user_assigned', 1, '', 0, '', '', 0, 0, 0, '', 0, '', 'minwidth200');
	print '</td></tr>';

	// External user fields
	print '<tr id="row_external_name" style="display:none;"><td>'.$langs->trans("ExternalUserName").'</td><td>';
	print '<input type="text" name="external_user_name" class="flat minwidth200" value="'.dol_escape_htmltag(GETPOST('external_user_name', 'alpha')).'">';
	print '</td></tr>';
	
	print '<tr id="row_external_email" style="display:none;"><td>'.$langs->trans("ExternalUserEmail").'</td><td>';
	print '<input type="email" name="external_user_email" class="flat minwidth200" value="'.dol_escape_htmltag(GETPOST('external_user_email', 'alpha')).'">';
	print '</td></tr>';

	print '</table>';

	print dol_get_fiche_end();

	print '<div class="center">';
	print '<input type="submit" class="button button-save" name="save" value="'.$langs->trans("Create").'">';
	print ' &nbsp; ';
	print '<input type="submit" class="button button-cancel" name="cancel" value="'.$langs->trans("Cancel").'">';
	print '</div>';

	print '</form>';

	// JavaScript to toggle assignment fields
	print '<script type="text/javascript">
	jQuery(document).ready(function() {
		jQuery("input[name=assign_type]").change(function() {
			if (jQuery(this).val() == "internal") {
				jQuery("#row_internal_user").show();
				jQuery("#row_external_name").hide();
				jQuery("#row_external_email").hide();
			} else {
				jQuery("#row_internal_user").hide();
				jQuery("#row_external_name").show();
				jQuery("#row_external_email").show();
			}
		});
	});
	</script>';
}

// Part to edit record
if (($id || $ref) && $action == 'edit') {
	print load_fiche_titre($langs->trans("EditDevTask"), '', 'fa-tasks');

	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="update">';
	print '<input type="hidden" name="id" value="'.$object->id.'">';
	if ($backtopage) {
		print '<input type="hidden" name="backtopage" value="'.$backtopage.'">';
	}

	print dol_get_fiche_head();

	print '<table class="border centpercent tableforfieldedit">'."\n";

	// Project (read-only)
	print '<tr><td class="titlefieldcreate">'.$langs->trans("Project").'</td><td>';
	print $project->getNomUrl(1);
	print '</td></tr>';

	// Phase (read-only)
	print '<tr><td>'.$langs->trans("Phase").'</td><td>';
	print $phase->phase_name;
	print '</td></tr>';

	// Task name
	print '<tr><td class="fieldrequired">'.$langs->trans("TaskName").'</td><td>';
	print '<input type="text" name="task_name" class="flat minwidth300" value="'.dol_escape_htmltag($object->task_name).'" required>';
	print '</td></tr>';

	// Description
	print '<tr><td class="tdtop">'.$langs->trans("Description").'</td><td>';
	require_once DOL_DOCUMENT_ROOT.'/core/class/doleditor.class.php';
	$doleditor = new DolEditor('description', $object->description, '', 200, 'dolibarr_notes', '', false, true, getDolGlobalInt('FCKEDITOR_ENABLE_SOCIETE'), ROWS_4, '90%');
	$doleditor->Create();
	print '</td></tr>';

	// Task order
	print '<tr><td>'.$langs->trans("TaskOrder").'</td><td>';
	print '<input type="number" name="task_order" class="flat" value="'.$object->task_order.'" min="1">';
	print '</td></tr>';

	// Assignment type
	$is_internal = !empty($object->fk_user_assigned);
	print '<tr><td class="fieldrequired">'.$langs->trans("AssignmentType").'</td><td>';
	print '<input type="radio" name="assign_type" value="internal" id="assign_internal"'.($is_internal ? ' checked' : '').'> <label for="assign_internal">'.$langs->trans("InternalUser").'</label>';
	print ' &nbsp; ';
	print '<input type="radio" name="assign_type" value="external" id="assign_external"'.(!$is_internal ? ' checked' : '').'> <label for="assign_external">'.$langs->trans("ExternalUser").'</label>';
	print '</td></tr>';

	// Internal user assignment
	print '<tr id="row_internal_user"'.(!$is_internal ? ' style="display:none;"' : '').'><td>'.$langs->trans("AssignedTo").'</td><td>';
	print $form->select_dolusers($object->fk_user_assigned, 'fk_user_assigned', 1, '', 0, '', '', 0, 0, 0, '', 0, '', 'minwidth200');
	print '</td></tr>';

	// External user fields
	print '<tr id="row_external_name"'.($is_internal ? ' style="display:none;"' : '').'><td>'.$langs->trans("ExternalUserName").'</td><td>';
	print '<input type="text" name="external_user_name" class="flat minwidth200" value="'.dol_escape_htmltag($object->external_user_name).'">';
	print '</td></tr>';
	
	print '<tr id="row_external_email"'.($is_internal ? ' style="display:none;"' : '').'><td>'.$langs->trans("ExternalUserEmail").'</td><td>';
	print '<input type="email" name="external_user_email" class="flat minwidth200" value="'.dol_escape_htmltag($object->external_user_email).'">';
	print '</td></tr>';

	// Other attributes (extrafields)
	include DOL_DOCUMENT_ROOT.'/core/tpl/extrafields_edit.tpl.php';

	print '</table>';

	print dol_get_fiche_end();

	print '<div class="center">';
	print '<input type="submit" class="button button-save" name="save" value="'.$langs->trans("Save").'">';
	print ' &nbsp; ';
	print '<input type="submit" class="button button-cancel" name="cancel" value="'.$langs->trans("Cancel").'">';
	print '</div>';

	print '</form>';

	// JavaScript to toggle assignment fields
	print '<script type="text/javascript">
	jQuery(document).ready(function() {
		jQuery("input[name=assign_type]").change(function() {
			if (jQuery(this).val() == "internal") {
				jQuery("#row_internal_user").show();
				jQuery("#row_external_name").hide();
				jQuery("#row_external_email").hide();
			} else {
				jQuery("#row_internal_user").hide();
				jQuery("#row_external_name").show();
				jQuery("#row_external_email").show();
			}
		});
	});
	</script>';
}

// Part to show record
if ($object->id > 0 && (empty($action) || ($action != 'edit' && $action != 'create'))) {
	$res = $object->fetch_optionals();

	$head = array();
	$head[0][0] = $_SERVER["PHP_SELF"].'?id='.$object->id;
	$head[0][1] = $langs->trans("DevTask");
	$head[0][2] = 'card';

	print dol_get_fiche_head($head, 'card', $langs->trans("DevTask"), -1, 'fa-tasks');

	// Object card
	$linkback = '<a href="'.dol_buildpath('/custom/proddeviso/dev_project_card.php', 1).'?id='.$object->fk_project.'">'.$langs->trans("BackToList").'</a>';

	$morehtmlref = '<div class="refidno">';
	$morehtmlref .= $langs->trans("Project").': '.$project->getNomUrl(1);
	$morehtmlref .= '<br>'.$langs->trans("Phase").': '.$phase->phase_name;
	$morehtmlref .= '</div>';

	dol_banner_tab($object, 'ref', $linkback, 1, 'ref', 'ref', $morehtmlref);

	print '<div class="fichecenter">';
	print '<div class="fichehalfleft">';
	print '<div class="underbanner clearboth"></div>';
	print '<table class="border centpercent tableforfield">'."\n";

	// Task name
	print '<tr><td class="titlefield">'.$langs->trans("TaskName").'</td>';
	print '<td>'.dol_escape_htmltag($object->task_name).'</td></tr>';

	// Description
	print '<tr><td class="tdtop">'.$langs->trans("Description").'</td>';
	print '<td>'.dol_htmlentitiesbr($object->description).'</td></tr>';

	// Task order
	print '<tr><td>'.$langs->trans("TaskOrder").'</td>';
	print '<td>'.$object->task_order.'</td></tr>';

	// Status
	print '<tr><td>'.$langs->trans("Status").'</td><td>';
	print $object->getLibStatut(5);
	print '</td></tr>';

	// Progress
	print '<tr><td>'.$langs->trans("Progress").'</td><td>';
	print '<div style="display:flex; align-items:center;">';
	print '<div style="flex:1; max-width:200px; margin-right:10px;">';
	print '<div style="background:#f0f0f0; height:20px; border-radius:10px; overflow:hidden;">';
	print '<div style="background:#4CAF50; height:100%; width:'.(int)$object->progress_percent.'%; transition:width 0.3s;"></div>';
	print '</div>';
	print '</div>';
	print '<strong>'.(int)$object->progress_percent.'%</strong>';
	print '</div>';
	print '</td></tr>';

	// Started Date
	if ($object->started_date) {
		print '<tr><td>'.$langs->trans("StartedDate").'</td><td>';
		print dol_print_date($object->started_date, 'dayhour');
		print '</td></tr>';
	}

	// Completed Date
	if ($object->completed_date) {
		print '<tr><td>'.$langs->trans("CompletedDate").'</td><td>';
		print dol_print_date($object->completed_date, 'dayhour');
		print '</td></tr>';
	}

	print '</table>';
	print '</div>';

	print '<div class="fichehalfright">';
	print '<div class="underbanner clearboth"></div>';
	print '<table class="border centpercent tableforfield">'."\n";

	// Assigned user
	print '<tr><td class="titlefield">'.$langs->trans("AssignedTo").'</td><td>';
	if ($object->fk_user_assigned > 0) {
		$assigned_user = new User($db);
		$assigned_user->fetch($object->fk_user_assigned);
		print $assigned_user->getNomUrl(1);
	} elseif (!empty($object->external_user_name)) {
		print img_picto('', 'user').' '.$object->external_user_name;
		if (!empty($object->external_user_email)) {
			print ' &lt;'.$object->external_user_email.'&gt;';
		}
	} else {
		print '<span class="opacitymedium">'.$langs->trans("NotAssigned").'</span>';
	}
	print '</td></tr>';

	// Signature info
	if ($object->signature_fk_user) {
		print '<tr><td>'.$langs->trans("SignedBy").'</td><td>';
		$signer = new User($db);
		$signer->fetch($object->signature_fk_user);
		print $signer->getNomUrl(1);
		print '</td></tr>';

		print '<tr><td>'.$langs->trans("SignatureName").'</td><td>';
		print $object->signature_name;
		print '</td></tr>';

		print '<tr><td>'.$langs->trans("SignatureDate").'</td><td>';
		print dol_print_date($object->signature_date, 'dayhour');
		print '</td></tr>';

		if (!empty($object->signature_comment)) {
			print '<tr><td class="tdtop">'.$langs->trans("SignatureComment").'</td><td>';
			print dol_htmlentitiesbr($object->signature_comment);
			print '</td></tr>';
		}
	}

	// Other attributes (extrafields)
	include DOL_DOCUMENT_ROOT.'/core/tpl/extrafields_view.tpl.php';

print '</table>';
print '</div>';
print '</div>';

print '<div class="clearboth"></div>';

print dol_get_fiche_end();	// Quick Action Panels for Progress Tracking
	if ($permissiontoadd && $action != 'edit') {
		print '<div class="fichecenter"><div class="fichehalfleft">';
		
		// Combined Progress and Notes Update Form
		print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'" id="progress_notes_form">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="updateprogressandnotes">';
		print '<input type="hidden" name="id" value="'.$object->id.'">';
		
		// Progress Update Panel
		print '<div class="div-table-responsive-no-min">';
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th colspan="2">'.$langs->trans("UpdateProgress").'</th>';
		print '</tr>';
		print '<tr><td colspan="2">';
		
		print '<div style="padding:10px;">';
		print '<label for="progress_slider">'.$langs->trans("Progress").': <span id="progress_value">'.(int)$object->progress_percent.'</span>%</label><br>';
		print '<input type="range" id="progress_slider" name="progress_percent" min="0" max="100" value="'.(int)$object->progress_percent.'" ';
		print 'style="width:100%; margin:10px 0;" oninput="document.getElementById(\'progress_value\').textContent=this.value">';
		print '</div>';
		
		print '</td></tr>';
		print '</table>';
		print '</div>';
		
		print '</div><div class="fichehalfright">';
		
		// Processing Notes Panel
		print '<div class="div-table-responsive-no-min">';
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th>'.$langs->trans("ProcessingNotes").'</th>';
		print '</tr>';
		print '<tr><td>';
		
		print '<div style="padding:10px;">';
		require_once DOL_DOCUMENT_ROOT.'/core/class/doleditor.class.php';
		$doleditor = new DolEditor('note_processing', $object->note_processing, '', 200, 'dolibarr_notes', '', false, true, true, ROWS_4, '90%');
		$doleditor->Create();
		print '</div>';
		
		print '</td></tr>';
		print '</table>';
		print '</div>';
		
		print '</div></div>';
		print '<div class="clearboth"></div>';
		
		print '</form>';
		print '<br>';
	}

	// Buttons for actions
	print '<div class="tabsAction">'."\n";
	$parameters = array();
	$reshook = $hookmanager->executeHooks('addMoreActionsButtons', $parameters, $object, $action);
	if ($reshook < 0) {
		setEventMessages($hookmanager->error, $hookmanager->errors, 'errors');
	}

	if (empty($reshook)) {
		// Save Progress and Notes
		if ($permissiontoadd && $action != 'edit') {
			print '<a class="butAction" href="javascript:document.getElementById(\'progress_notes_form\').submit();">'.$langs->trans("Save").'</a>'."\n";
		}
		
		// Edit
		if ($permissiontoadd) {
			print '<a class="butAction" href="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'&action=edit&token='.newToken().'">'.$langs->trans("Modify").'</a>'."\n";
		}
		
		// Edit Assignment
		if ($permissiontoadd) {
			print '<a class="butAction" href="#" onclick="jQuery(\'#assignment_modal\').dialog(\'open\'); return false;">'.$langs->trans("ChangeAssignment").'</a>'."\n";
		}

		// Sign task (if not already signed and status is Under Review)
		if ($permissiontoadd && empty($object->signature_fk_user) && $object->status == DevTask::STATUS_UNDER_REVIEW) {
			print '<a class="butAction" href="#" onclick="jQuery(\'#sign_modal\').dialog(\'open\'); return false;">'.$langs->trans("SignTask").'</a>'."\n";
		}

		// Delete
		if ($permissiontodelete) {
			print dolGetButtonAction($langs->trans("Delete"), '', 'delete', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=delete&token='.newToken(), '', $permissiontodelete);
		}
	}
	print '</div>'."\n";
	
	// Assignment Change Modal
	if ($permissiontoadd) {
		print '<div id="assignment_modal" title="'.$langs->trans("ChangeAssignment").'" style="display:none;">';
		print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="update">';
		print '<input type="hidden" name="task_name" value="'.dol_escape_htmltag($object->task_name).'">';
		print '<input type="hidden" name="description" value="'.dol_escape_htmltag($object->description).'">';
		print '<input type="hidden" name="task_order" value="'.$object->task_order.'">';
		
		print '<table class="border centpercent">';
		
		// Assignment type
		$is_internal = !empty($object->fk_user_assigned);
		print '<tr><td class="fieldrequired titlefield">'.$langs->trans("AssignmentType").'</td><td>';
		print '<input type="radio" name="assign_type" value="internal" id="modal_assign_internal"'.($is_internal ? ' checked' : '').'> <label for="modal_assign_internal">'.$langs->trans("InternalUser").'</label>';
		print ' &nbsp; ';
		print '<input type="radio" name="assign_type" value="external" id="modal_assign_external"'.(!$is_internal ? ' checked' : '').'> <label for="modal_assign_external">'.$langs->trans("ExternalUser").'</label>';
		print '</td></tr>';
		
		// Internal user assignment
		print '<tr id="modal_row_internal_user"'.(!$is_internal ? ' style="display:none;"' : '').'><td>'.$langs->trans("AssignedTo").'</td><td>';
		print $form->select_dolusers($object->fk_user_assigned, 'fk_user_assigned', 1, '', 0, '', '', 0, 0, 0, '', 0, '', 'minwidth200');
		print '</td></tr>';
		
		// External user fields
		print '<tr id="modal_row_external_name"'.($is_internal ? ' style="display:none;"' : '').'><td>'.$langs->trans("ExternalUserName").'</td><td>';
		print '<input type="text" name="external_user_name" class="flat minwidth200" value="'.dol_escape_htmltag($object->external_user_name).'">';
		print '</td></tr>';
		
		print '<tr id="modal_row_external_email"'.($is_internal ? ' style="display:none;"' : '').'><td>'.$langs->trans("ExternalUserEmail").'</td><td>';
		print '<input type="email" name="external_user_email" class="flat minwidth200" value="'.dol_escape_htmltag($object->external_user_email).'">';
		print '</td></tr>';
		
		print '</table>';
		
		print '<div class="center" style="margin-top:15px;">';
		print '<input type="submit" class="button button-save" value="'.$langs->trans("Save").'">';
		print '</div>';
		
		print '</form>';
		print '</div>';

		print '<script type="text/javascript">
		jQuery(document).ready(function() {
			jQuery("#assignment_modal").dialog({
				autoOpen: false,
				modal: true,
				width: 600,
				buttons: {
					"'.$langs->trans("Close").'": function() {
						jQuery(this).dialog("close");
					}
				}
			});
			
			jQuery("#assignment_modal input[name=assign_type]").change(function() {
				if (jQuery(this).val() == "internal") {
					jQuery("#modal_row_internal_user").show();
					jQuery("#modal_row_external_name").hide();
					jQuery("#modal_row_external_email").hide();
				} else {
					jQuery("#modal_row_internal_user").hide();
					jQuery("#modal_row_external_name").show();
					jQuery("#modal_row_external_email").show();
				}
			});
		});
		</script>';
	}

	// Documents section
	print '<div class="fichecenter"><div class="fichehalfleft">';
	print '<div class="underbanner clearboth"></div>';
	
	print load_fiche_titre($langs->trans("AttachedFiles"), '', 'file');
	
	// Create project-based upload directory structure
	$project_ref = $project->ref ? $project->ref : 'project_'.$object->fk_project;
	$upload_dir = $conf->proddeviso->dir_output.'/'.$project_ref.'/task_'.$object->id;
	$relativepathwithnofile = $project_ref.'/task_'.$object->id.'/';
	
	// Upload form
	if ($user->hasRight('proddeviso', 'proddeviso', 'write')) {
		$max_file_size = (!empty($conf->global->MAIN_UPLOAD_DOC) ? $conf->global->MAIN_UPLOAD_DOC * 1024 : 10485760); // Convert KB to bytes
		
		print '<form name="userfile" id="upload_form" action="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'" enctype="multipart/form-data" method="POST">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<table class="noborder" width="100%">';
		print '<tr class="liste_titre">';
		print '<td>'.$langs->trans("AttachANewFile").'</td>';
		print '</tr>';
		print '<tr><td>';
		print '<input type="file" id="userfile_input" name="userfile" size="40">';
		print ' <input type="submit" class="button" name="sendit" value="'.$langs->trans("Upload").'">';
		print '<span class="opacitymedium"> (Max: '.dol_print_size($max_file_size).')</span>';
		print '</td></tr>';
		print '</table>';
		print '</form>';
		
		print '<script type="text/javascript">
		document.getElementById("upload_form").addEventListener("submit", function(e) {
			var fileInput = document.getElementById("userfile_input");
			if (!fileInput.files || fileInput.files.length === 0) {
				alert("'.$langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("File")).'");
				e.preventDefault();
				return false;
			}
			var maxSize = '.$max_file_size.';
			if (fileInput.files[0].size > maxSize) {
				alert("File is too large. Maximum size: " + Math.round(maxSize/1024/1024) + " MB");
				e.preventDefault();
				return false;
			}
		});
		</script>';
		
		print '<br>';
	}
	
	// List uploaded files
	require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
	$filearray = dol_dir_list($upload_dir, "files", 0, '', '(\.meta|_preview.*\.png)$', 'date', SORT_DESC, 1);
	
	if (count($filearray) > 0) {
		print '<table class="noborder" width="100%">';
		print '<tr class="liste_titre">';
		print '<td>'.$langs->trans("Documents").'</td>';
		print '<td class="right">'.$langs->trans("Size").'</td>';
		print '<td class="right">'.$langs->trans("Date").'</td>';
		print '<td></td>';
		print '</tr>';
		
		foreach ($filearray as $file) {
			print '<tr class="oddeven">';
			print '<td>';
			print '<a href="'.DOL_URL_ROOT.'/document.php?modulepart=proddeviso&file='.urlencode($relativepathwithnofile.basename($file['name'])).'">';
			print img_mime($file['name']).' '.basename($file['name']);
			print '</a>';
			print '</td>';
			print '<td class="right">'.dol_print_size($file['size']).'</td>';
			print '<td class="right">'.dol_print_date($file['date'], 'dayhour').'</td>';
			print '<td class="right">';
			if ($user->hasRight('proddeviso', 'proddeviso', 'delete')) {
				print '<a href="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'&action=delete_file&file='.urlencode(basename($file['name'])).'&token='.newToken().'" class="deletefilelink">'.img_delete().'</a>';
			}
			print '</td>';
			print '</tr>';
		}
		print '</table>';
	} else {
		print '<div class="opacitymedium">'.$langs->trans("NoFileFound").'</div>';
	}
	
	print '</div></div>';
	print '<div class="clearboth"></div>';
	print '<br>';

	// Signature modal
	if ($permissiontoadd && empty($object->signature_fk_user) && $object->status == DevTask::STATUS_UNDER_REVIEW) {
		print '<div id="sign_modal" title="'.$langs->trans("SignTask").'" style="display:none;">';
		print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'">';
		print '<input type="hidden" name="token" value="'.newToken().'">';
		print '<input type="hidden" name="action" value="sign">';
		
		print '<table class="border centpercent">';
		
		print '<tr><td class="fieldrequired">'.$langs->trans("SignatureName").'</td><td>';
		print '<input type="text" name="signature_name" class="flat minwidth300" value="'.$user->getFullName($langs).'" required>';
		print '</td></tr>';
		
		print '<tr><td class="fieldrequired">'.$langs->trans("SignatureDate").'</td><td>';
		print $form->selectDate(dol_now(), 'signature_date', 1, 1, 0, '', 1, 1);
		print '</td></tr>';
		
		print '<tr><td class="tdtop">'.$langs->trans("SignatureComment").'</td><td>';
		print '<textarea name="signature_comment" class="flat" rows="4" cols="80"></textarea>';
		print '</td></tr>';
		
		print '</table>';
		
		print '<div class="center">';
		print '<input type="submit" class="button" value="'.$langs->trans("Sign").'">';
		print '</div>';
		
		print '</form>';
		print '</div>';

		print '<script type="text/javascript">
		jQuery(document).ready(function() {
			jQuery("#sign_modal").dialog({
				autoOpen: false,
				modal: true,
				width: 600,
				buttons: {
					"'.$langs->trans("Close").'": function() {
						jQuery(this).dialog("close");
					}
				}
			});
		});
		</script>';
	}
}

// End of page
llxFooter();
$db->close();
