<?php
/* Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

/**
 * \file       dev_phases_overview.php
 * \ingroup    proddeviso
 * \brief      Overview page showing all development phases with their task templates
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

require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.form.class.php';
dol_include_once('/proddeviso/lib/proddeviso.lib.php');
dol_include_once('/proddeviso/class/dev_phase.class.php');

// Load translation files
$langs->loadLangs(array("proddeviso@proddeviso", "admin"));

// Security check
if (!$user->hasRight('proddeviso', 'proddeviso', 'read')) {
	accessforbidden();
}

// Actions
$action = GETPOST('action', 'aZ09');
$id = GETPOSTINT('id');
$fk_phase = GETPOSTINT('fk_phase');
$task_name = GETPOST('task_name', 'alpha');
$description = GETPOST('description', 'restricthtml');
$task_order = GETPOSTINT('task_order');
$is_active = GETPOSTINT('is_active');
$cancel = GETPOST('cancel', 'alpha');

$error = 0;

// Create new task template
if ($action == 'add' && !$cancel) {
	if (empty($task_name)) {
		$error++;
		setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("TaskName")), null, 'errors');
	}
	if (empty($fk_phase)) {
		$error++;
		setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("Phase")), null, 'errors');
	}

	if (!$error) {
		$sql = "INSERT INTO ".MAIN_DB_PREFIX."proddeviso_dev_task_template";
		$sql .= " (entity, fk_phase, task_order, task_name, description, is_active, date_creation, fk_user_creat)";
		$sql .= " VALUES (";
		$sql .= $conf->entity.", ";
		$sql .= (int)$fk_phase.", ";
		$sql .= (int)$task_order.", ";
		$sql .= "'".$db->escape($task_name)."', ";
		$sql .= "'".$db->escape($description)."', ";
		$sql .= (isset($is_active) ? (int)$is_active : 1).", ";
		$sql .= "'".$db->idate(dol_now())."', ";
		$sql .= $user->id;
		$sql .= ")";

		$result = $db->query($sql);
		if ($result) {
			setEventMessages($langs->trans("TaskTemplateCreated"), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"]);
			exit;
		} else {
			$error++;
			setEventMessages($db->lasterror(), null, 'errors');
		}
	}
	$action = 'create';
}

// Update task template
if ($action == 'update' && !$cancel) {
	if (empty($task_name)) {
		$error++;
		setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("TaskName")), null, 'errors');
	}

	if (!$error) {
		$sql = "UPDATE ".MAIN_DB_PREFIX."proddeviso_dev_task_template SET";
		$sql .= " task_name = '".$db->escape($task_name)."',";
		$sql .= " description = '".$db->escape($description)."',";
		$sql .= " task_order = ".(int)$task_order.",";
		$sql .= " is_active = ".(isset($is_active) ? (int)$is_active : 1).",";
		$sql .= " fk_user_modif = ".$user->id;
		$sql .= " WHERE rowid = ".(int)$id;

		$result = $db->query($sql);
		if ($result) {
			setEventMessages($langs->trans("TaskTemplateUpdated"), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"]);
			exit;
		} else {
			$error++;
			setEventMessages($db->lasterror(), null, 'errors');
		}
	}
	$action = 'edit';
}

// Delete task template
if ($action == 'confirm_delete' && GETPOST('confirm', 'alpha') == 'yes') {
	$sql = "DELETE FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template";
	$sql .= " WHERE rowid = ".(int)$id;

	$result = $db->query($sql);
	if ($result) {
		setEventMessages($langs->trans("TaskTemplateDeleted"), null, 'mesgs');
		header("Location: ".$_SERVER["PHP_SELF"]);
		exit;
	} else {
		setEventMessages($db->lasterror(), null, 'errors');
	}
}

/*
 * View
 */

$form = new Form($db);
$title = $langs->trans("DevelopmentPhasesOverview");
$help_url = '';

llxHeader('', $title, $help_url);

$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans("BackToModuleList").'</a>';
print load_fiche_titre($title, $linkback, 'title_setup');

$head = proddevisoAdminPrepareHead();
print dol_get_fiche_head($head, 'dev_phases_overview', $langs->trans("Module104600Name"), -1, 'proddeviso@proddeviso');

print '<div class="info">';
print $langs->trans("DevelopmentPhasesOverviewDesc");
print '</div>';

// Get all phases
$sql = "SELECT rowid, phase_code, phase_name, phase_order";
$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_phase";
$sql .= " WHERE entity IN (".getEntity('proddeviso').")";
$sql .= " AND is_active = 1";
$sql .= " ORDER BY phase_order ASC";

$resql = $db->query($sql);
$phases = array();
if ($resql) {
	while ($obj = $db->fetch_object($resql)) {
		$phases[$obj->rowid] = $obj;
	}
	$db->free($resql);
}

// Create/Edit form
if ($action == 'create' || $action == 'edit') {
	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="'.($action == 'create' ? 'add' : 'update').'">';
	if ($action == 'edit') {
		print '<input type="hidden" name="id" value="'.$id.'">';
	}
	
	print '<table class="border centpercent">';
	
	// Phase
	print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans("Phase").'</td><td>';
	if ($action == 'create') {
		print '<select name="fk_phase" class="flat minwidth200" required>';
		print '<option value="">-- '.$langs->trans("Select").' --</option>';
		foreach ($phases as $phase_id => $phase) {
			$selected = ($fk_phase == $phase_id) ? ' selected' : '';
			print '<option value="'.$phase_id.'"'.$selected.'>'.$phase->phase_name.'</option>';
		}
		print '</select>';
	} else {
		// Get current phase for edit
		$sql = "SELECT fk_phase FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template WHERE rowid = ".(int)$id;
		$resql = $db->query($sql);
		if ($resql) {
			$obj = $db->fetch_object($resql);
			$current_phase_id = $obj->fk_phase;
			if (isset($phases[$current_phase_id])) {
				print $phases[$current_phase_id]->phase_name;
			}
		}
	}
	print '</td></tr>';
	
	// Task Name
	if ($action == 'edit') {
		$sql = "SELECT task_name, description, task_order, is_active FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template WHERE rowid = ".(int)$id;
		$resql = $db->query($sql);
		if ($resql) {
			$obj = $db->fetch_object($resql);
			$task_name = $obj->task_name;
			$description = $obj->description;
			$task_order = $obj->task_order;
			$is_active = $obj->is_active;
		}
	}
	
	print '<tr><td class="fieldrequired">'.$langs->trans("TaskName").'</td><td>';
	print '<input type="text" name="task_name" class="flat minwidth300" value="'.dol_escape_htmltag($task_name).'" required>';
	print '</td></tr>';
	
	// Description
	print '<tr><td>'.$langs->trans("Description").'</td><td>';
	print '<textarea name="description" class="flat minwidth400" rows="4">'.dol_escape_htmltag($description).'</textarea>';
	print '</td></tr>';
	
	// Order
	print '<tr><td>'.$langs->trans("Order").'</td><td>';
	print '<input type="number" name="task_order" class="flat maxwidth50" value="'.($task_order > 0 ? $task_order : 10).'" min="0">';
	print '</td></tr>';
	
	// Active
	print '<tr><td>'.$langs->trans("Active").'</td><td>';
	print '<input type="checkbox" name="is_active" value="1"'.(!isset($is_active) || $is_active ? ' checked' : '').'>';
	print '</td></tr>';
	
	print '</table>';
	
	print '<div class="center">';
	print '<input type="submit" class="button button-save" value="'.$langs->trans("Save").'">';
	print ' &nbsp; ';
	print '<input type="submit" class="button button-cancel" name="cancel" value="'.$langs->trans("Cancel").'">';
	print '</div>';
	
	print '</form>';
	
} else {
	// List view - show all phases with their tasks
	print '<div class="div-table-responsive-no-min">';
	
	$total_tasks = 0;
	$total_active_tasks = 0;
	
	foreach ($phases as $phase_id => $phase) {
		print '<h3>'.$phase->phase_order.'. '.$phase->phase_name.' <span class="opacitymedium">('.$phase->phase_code.')</span></h3>';
		
		// Get tasks for this phase
		$sql = "SELECT rowid, task_name, description, task_order, is_active";
		$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template";
		$sql .= " WHERE fk_phase = ".(int)$phase_id;
		$sql .= " AND entity IN (".getEntity('proddeviso').")";
		$sql .= " ORDER BY task_order ASC, rowid ASC";
		
		$resql = $db->query($sql);
		if ($resql) {
			$num = $db->num_rows($resql);
			$total_tasks += $num;
			
			if ($num == 0) {
				print '<div class="opacitymedium">'.$langs->trans("NoTaskTemplates").'</div>';
			} else {
				print '<table class="noborder centpercent">';
				print '<tr class="liste_titre">';
				print '<th class="center" width="40">#</th>';
				print '<th>'.$langs->trans("TaskName").'</th>';
				print '<th>'.$langs->trans("Description").'</th>';
				print '<th class="center" width="60">'.$langs->trans("Active").'</th>';
				print '<th class="center" width="80">'.$langs->trans("Actions").'</th>';
				print '</tr>';
				
				while ($obj = $db->fetch_object($resql)) {
					if ($obj->is_active) {
						$total_active_tasks++;
					}
					
					print '<tr class="oddeven">';
					
					// Order
					print '<td class="center">'.$obj->task_order.'</td>';
					
					// Task name
					print '<td><strong>'.dol_escape_htmltag($obj->task_name).'</strong></td>';
					
					// Description
					print '<td class="small">';
					if (!empty($obj->description)) {
						print dol_trunc($obj->description, 100);
					} else {
						print '<span class="opacitymedium">-</span>';
					}
					print '</td>';
					
					// Active
					print '<td class="center">';
					if ($obj->is_active) {
						print '<span class="badge badge-status4 badge-status">'.img_picto('', 'tick').'</span>';
					} else {
						print '<span class="badge badge-status8 badge-status">-</span>';
					}
					print '</td>';
					
					// Actions
					print '<td class="center nowraponall">';
					print '<a class="editfielda" href="'.$_SERVER["PHP_SELF"].'?action=edit&id='.$obj->rowid.'&token='.newToken().'">';
					print img_edit();
					print '</a>';
					print ' <a href="'.$_SERVER["PHP_SELF"].'?action=delete&id='.$obj->rowid.'&token='.newToken().'">';
					print img_delete();
					print '</a>';
					print '</td>';
					
					print '</tr>';
				}
				
				print '</table>';
			}
			
			$db->free($resql);
		}
		
		// Add new task button
		print '<div class="center" style="margin-top:10px; margin-bottom:30px;">';
		print '<a class="button button-add" href="'.$_SERVER["PHP_SELF"].'?action=create&fk_phase='.$phase_id.'&token='.newToken().'">';
		print $langs->trans("AddTaskTemplate");
		print '</a>';
		print '</div>';
	}
	
	print '</div>';
	
	// Summary statistics
	print '<div class="fichecenter" style="margin-top: 30px;">';
	print '<div class="div-table-responsive-no-min">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th colspan="2">'.$langs->trans("Summary").'</th>';
	print '</tr>';
	print '<tr class="oddeven">';
	print '<td width="50%">'.$langs->trans("TotalPhases").'</td>';
	print '<td width="50%"><strong>'.count($phases).'</strong></td>';
	print '</tr>';
	print '<tr class="oddeven">';
	print '<td>'.$langs->trans("TotalTaskTemplates").'</td>';
	print '<td><strong>'.$total_tasks.'</strong></td>';
	print '</tr>';
	print '<tr class="oddeven">';
	print '<td>'.$langs->trans("ActiveTaskTemplates").'</td>';
	print '<td><strong>'.$total_active_tasks.'</strong></td>';
	print '</tr>';
	print '</table>';
	print '</div>';
	print '</div>';
}

// Delete confirmation
if ($action == 'delete') {
	print $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$id, $langs->trans("DeleteTaskTemplate"), $langs->trans("ConfirmDeleteTaskTemplate"), 'confirm_delete', '', 0, 1);
}

print dol_get_fiche_end();

llxFooter();
$db->close();
