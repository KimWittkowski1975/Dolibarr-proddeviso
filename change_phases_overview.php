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
 * \file       change_phases_overview.php
 * \ingroup    proddeviso
 * \brief      Overview page showing all change management phases with their task templates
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

// Load translation files
$langs->loadLangs(array("proddeviso@proddeviso", "admin"));

// Security check
if (!$user->hasRight('proddeviso', 'proddeviso', 'read')) {
	accessforbidden();
}

// Actions
$action = GETPOST('action', 'aZ09');
$id = GETPOSTINT('id');
$phase_name = GETPOST('phase_name', 'alpha');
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
	if (empty($phase_name)) {
		$error++;
		setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("Phase")), null, 'errors');
	}

	if (!$error) {
		$sql = "INSERT INTO ".MAIN_DB_PREFIX."proddeviso_change_task_template";
		$sql .= " (entity, phase_name, task_order, task_name, description, is_active, date_creation, fk_user_creat)";
		$sql .= " VALUES (";
		$sql .= $conf->entity.", ";
		$sql .= "'".$db->escape($phase_name)."', ";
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
		$sql = "UPDATE ".MAIN_DB_PREFIX."proddeviso_change_task_template SET";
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
	$sql = "DELETE FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template";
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

// Move task up
if ($action == 'up' && $id > 0) {
	$sql = "SELECT task_order, phase_name FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template WHERE rowid = ".(int)$id;
	$resql = $db->query($sql);
	if ($resql) {
		$obj = $db->fetch_object($resql);
		$current_order = $obj->task_order;
		$current_phase = $obj->phase_name;
		
		// Find previous task in same phase
		$sql = "SELECT rowid, task_order FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template";
		$sql .= " WHERE phase_name = '".$db->escape($current_phase)."'";
		$sql .= " AND task_order < ".(int)$current_order;
		$sql .= " ORDER BY task_order DESC LIMIT 1";
		
		$resql2 = $db->query($sql);
		if ($resql2 && $db->num_rows($resql2) > 0) {
			$obj2 = $db->fetch_object($resql2);
			
			// Swap orders
			$db->query("UPDATE ".MAIN_DB_PREFIX."proddeviso_change_task_template SET task_order = ".(int)$obj2->task_order." WHERE rowid = ".(int)$id);
			$db->query("UPDATE ".MAIN_DB_PREFIX."proddeviso_change_task_template SET task_order = ".(int)$current_order." WHERE rowid = ".(int)$obj2->rowid);
		}
	}
	header("Location: ".$_SERVER["PHP_SELF"]);
	exit;
}

// Move task down
if ($action == 'down' && $id > 0) {
	$sql = "SELECT task_order, phase_name FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template WHERE rowid = ".(int)$id;
	$resql = $db->query($sql);
	if ($resql) {
		$obj = $db->fetch_object($resql);
		$current_order = $obj->task_order;
		$current_phase = $obj->phase_name;
		
		// Find next task in same phase
		$sql = "SELECT rowid, task_order FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template";
		$sql .= " WHERE phase_name = '".$db->escape($current_phase)."'";
		$sql .= " AND task_order > ".(int)$current_order;
		$sql .= " ORDER BY task_order ASC LIMIT 1";
		
		$resql2 = $db->query($sql);
		if ($resql2 && $db->num_rows($resql2) > 0) {
			$obj2 = $db->fetch_object($resql2);
			
			// Swap orders
			$db->query("UPDATE ".MAIN_DB_PREFIX."proddeviso_change_task_template SET task_order = ".(int)$obj2->task_order." WHERE rowid = ".(int)$id);
			$db->query("UPDATE ".MAIN_DB_PREFIX."proddeviso_change_task_template SET task_order = ".(int)$current_order." WHERE rowid = ".(int)$obj2->rowid);
		}
	}
	header("Location: ".$_SERVER["PHP_SELF"]);
	exit;
}

/*
 * View
 */

$form = new Form($db);

$title = $langs->trans("ChangePhasesOverview");
$help_url = '';

llxHeader('', $title, $help_url);

$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans("BackToModuleList").'</a>';
print load_fiche_titre($title, $linkback, 'title_setup');

$head = proddevisoAdminPrepareHead();
print dol_get_fiche_head($head, 'change_phases_overview', $langs->trans("Module104600Name"), -1, 'proddeviso@proddeviso');

print '<div class="info">';
print $langs->trans("ChangePhasesOverviewDesc");
print '</div>';

// Create or Edit form
if ($action == 'create' || $action == 'edit') {
	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="'.($action == 'create' ? 'add' : 'update').'">';
	if ($action == 'edit') {
		print '<input type="hidden" name="id" value="'.$id.'">';
	}
	
	print '<table class="border centpercent">';
	
	// Phase Selection
	print '<tr><td class="fieldrequired">'.$langs->trans("Phase").'</td><td>';
	if ($action == 'create') {
		print '<select name="phase_name" class="flat minwidth300" required>';
		print '<option value="">-- '.$langs->trans("Select").' --</option>';
		
		$change_phases_select = array(
			'Change Submission',
			'Initial Review',
			'Impact Assessment',
			'Department Reviews',
			'CCB Decision',
			'Implementation',
			'Verification',
			'Closure'
		);
		
		foreach ($change_phases_select as $pn) {
			$selected = ($phase_name == $pn) ? ' selected' : '';
			print '<option value="'.dol_escape_htmltag($pn).'"'.$selected.'>'.dol_escape_htmltag($pn).'</option>';
		}
		print '</select>';
	} else {
		// Show current phase (read-only when editing)
		$sql = "SELECT phase_name FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template WHERE rowid = ".(int)$id;
		$resql = $db->query($sql);
		if ($resql) {
			$obj = $db->fetch_object($resql);
			print dol_escape_htmltag($obj->phase_name);
		}
	}
	print '</td></tr>';
	
	// Task Name
	if ($action == 'edit') {
		$sql = "SELECT task_name, description, task_order, is_active FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template WHERE rowid = ".(int)$id;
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

// Hardcoded 8 ISO Change Management Phases
$change_phases = array(
	array('order' => 1, 'name' => 'Change Submission', 'desc' => 'Initial submission and documentation of the change request'),
	array('order' => 2, 'name' => 'Initial Review', 'desc' => 'Initial assessment and validation of the change request'),
	array('order' => 3, 'name' => 'Impact Assessment', 'desc' => 'Detailed analysis of potential impacts and risks'),
	array('order' => 4, 'name' => 'Department Reviews', 'desc' => 'Review by all affected departments and stakeholders'),
	array('order' => 5, 'name' => 'CCB Decision', 'desc' => 'Change Control Board evaluation and decision'),
	array('order' => 6, 'name' => 'Implementation', 'desc' => 'Execution of approved changes'),
	array('order' => 7, 'name' => 'Verification', 'desc' => 'Verification that changes were implemented correctly'),
	array('order' => 8, 'name' => 'Closure', 'desc' => 'Final documentation and formal closure of the change request')
);

$total_tasks = 0;
$total_active_tasks = 0;

foreach ($change_phases as $phase) {
	// Phase header
	print '<div class="div-table-responsive-no-min" style="margin-bottom: 30px;">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th colspan="5">';
	print '<span style="font-size: 1.2em;">'.($phase['order']).'. '.$phase['name'].'</span>';
	print '</th>';
	print '</tr>';
	
	// Phase description
	if (!empty($phase['desc'])) {
		print '<tr><td colspan="5" class="opacitymedium" style="padding: 10px;">';
		print dol_escape_htmltag($phase['desc']);
		print '</td></tr>';
	}
	
	// Get tasks for this phase
	$sql = "SELECT t.rowid, t.task_order, t.task_name, t.description, t.is_active";
	$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template as t";
	$sql .= " WHERE t.phase_name = '".$db->escape($phase['name'])."'";
	$sql .= " AND t.entity IN (".getEntity('proddeviso').")";
	$sql .= " ORDER BY t.task_order ASC, t.rowid ASC";
	
	$resql = $db->query($sql);
	if ($resql) {
		$num_tasks = $db->num_rows($resql);
		$total_tasks += $num_tasks;
		
		if ($num_tasks == 0) {
			print '<tr><td colspan="6" class="center opacitymedium" style="padding: 20px;">';
			print $langs->trans("NoTaskTemplatesForPhase");
			print '</td></tr>';
		} else {
			// Table header for tasks
			print '<tr class="liste_titre">';
			print '<th style="width: 40px;" class="center">#</th>';
			print '<th>'.$langs->trans("TaskName").'</th>';
			print '<th>'.$langs->trans("Description").'</th>';
			print '<th style="width: 80px;" class="center">'.$langs->trans("Status").'</th>';
			print '<th style="width: 120px;" class="center">'.$langs->trans("Actions").'</th>';
			print '</tr>';
			
			$i = 0;
			while ($task = $db->fetch_object($resql)) {
				$i++;
				if ($task->is_active) {
					$total_active_tasks++;
				}
				
				print '<tr class="oddeven">';
				
				// Task order
				print '<td class="center">'.$task->task_order.'</td>';
				
				// Task name
				print '<td><strong>'.dol_escape_htmltag($task->task_name).'</strong></td>';
				
				// Description
				print '<td class="small">';
				if (!empty($task->description)) {
					$desc = dol_trunc($task->description, 100);
					print '<span title="'.dol_escape_htmltag($task->description).'">'.dol_escape_htmltag($desc).'</span>';
				} else {
					print '<span class="opacitymedium">-</span>';
				}
				print '</td>';
				
				// Active status
				print '<td class="center">';
				if ($task->is_active) {
					print '<span class="badge badge-status4 badge-status">'.img_picto('', 'tick').'</span>';
				} else {
					print '<span class="badge badge-status8 badge-status">'.$langs->trans("Inactive").'</span>';
				}
				print '</td>';
				
				// Actions
				print '<td class="center nowraponall">';
				
				// Edit
				print '<a class="editfielda" href="'.$_SERVER["PHP_SELF"].'?action=edit&id='.$task->rowid.'&token='.newToken().'">';
				print img_edit();
				print '</a>';
				
				// Up
				if ($i > 1) {
					print ' <a href="'.$_SERVER["PHP_SELF"].'?action=up&id='.$task->rowid.'&token='.newToken().'">';
					print img_up();
					print '</a>';
				} else {
					print ' <span style="opacity:0.3">'.img_up().'</span>';
				}
				
				// Down
				if ($i < $num_tasks) {
					print ' <a href="'.$_SERVER["PHP_SELF"].'?action=down&id='.$task->rowid.'&token='.newToken().'">';
					print img_down();
					print '</a>';
				} else {
					print ' <span style="opacity:0.3">'.img_down().'</span>';
				}
				
				// Delete
				print ' <a href="'.$_SERVER["PHP_SELF"].'?action=delete&id='.$task->rowid.'&token='.newToken().'">';
				print img_delete();
				print '</a>';
				
				print '</td>';
				
				print '</tr>';
			}
		}
		$db->free($resql);
	}
	
	print '</table>';
	
	// Add new task button for this phase
	print '<div class="center" style="margin-top: 10px; margin-bottom: 30px;">';
	print '<a class="button button-add" href="'.$_SERVER["PHP_SELF"].'?action=create&phase_name='.urlencode($phase['name']).'&token='.newToken().'">';
	print $langs->trans("AddTaskTemplate");
	print '</a>';
	print '</div>';
	
	print '</div>';
}

// Summary statistics
print '<div class="fichecenter">';
print '<div class="div-table-responsive-no-min">';
print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<th colspan="2">'.$langs->trans("Summary").'</th>';
print '</tr>';
print '<tr class="oddeven">';
print '<td width="50%">'.$langs->trans("TotalPhases").'</td>';
print '<td width="50%"><strong>'.count($change_phases).'</strong></td>';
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

} // End of else (list view)

// Delete confirmation
if ($action == 'delete') {
	print $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$id, $langs->trans("DeleteTaskTemplate"), $langs->trans("ConfirmDeleteTaskTemplate"), 'confirm_delete', '', 0, 1);
}

print dol_get_fiche_end();

llxFooter();
$db->close();
