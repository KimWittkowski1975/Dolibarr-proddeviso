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
 * \file    admin/change_task_templates.php
 * \ingroup proddeviso
 * \brief   Change Management Task Templates Management
 */

// Load Dolibarr environment
$res = 0;
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) {
	$res = @include $_SERVER["CONTEXT_DOCUMENT_ROOT"]."/main.inc.php";
}
$tmp = empty($_SERVER['SCRIPT_FILENAME']) ? '' : $_SERVER['SCRIPT_FILENAME'];
$tmp2 = realpath(__FILE__);
$i = strlen($tmp) - 1;
$j = strlen($tmp2) - 1;
while ($i > 0 && $j > 0 && isset($tmp[$i]) && isset($tmp2[$j]) && $tmp[$i] == $tmp2[$j]) {
	$i--;
	$j--;
}
if (!$res && $i > 0 && file_exists(substr($tmp, 0, ($i + 1))."/main.inc.php")) {
	$res = @include substr($tmp, 0, ($i + 1))."/main.inc.php";
}
if (!$res && $i > 0 && file_exists(dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php")) {
	$res = @include dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php";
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
$template_name = GETPOST('template_name', 'alphanohtml');
$selected_tasks = GETPOST('selected_tasks', 'array');
$cancel = GETPOST('cancel', 'alpha');

if ($action == 'save_template' && !$cancel && !empty($template_name) && !empty($selected_tasks)) {
	$db->begin();
	
	$error = 0;
	
	// First, check if template name already exists
	$sql = "SELECT COUNT(*) as nb FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set";
	$sql .= " WHERE entity = ".(int)$conf->entity;
	$sql .= " AND template_name = '".$db->escape($template_name)."'";
	$resql = $db->query($sql);
	if ($resql) {
		$obj = $db->fetch_object($resql);
		if ($obj->nb > 0) {
			setEventMessages($langs->trans("TemplateNameAlreadyExists"), null, 'errors');
			$error++;
		}
		$db->free($resql);
	}
	
	if (!$error) {
		// Create template set
		$sql = "INSERT INTO ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set";
		$sql .= " (entity, template_name, date_creation, fk_user_creat)";
		$sql .= " VALUES (".(int)$conf->entity.", '".$db->escape($template_name)."', '".$db->idate(dol_now())."', ".(int)$user->id.")";
		
		if ($db->query($sql)) {
			$template_set_id = $db->last_insert_id(MAIN_DB_PREFIX."proddeviso_dev_task_template_set");
			
			// Add selected tasks to template
			foreach ($selected_tasks as $task_id) {
				$sql = "INSERT INTO ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set_line";
				$sql .= " (fk_template_set, fk_task_template)";
				$sql .= " VALUES (".(int)$template_set_id.", ".(int)$task_id.")";
				
				if (!$db->query($sql)) {
					$error++;
					break;
				}
			}
			
			if (!$error) {
				$db->commit();
				setEventMessages($langs->trans("TemplateSaved", count($selected_tasks)), null, 'mesgs');
				header("Location: ".$_SERVER["PHP_SELF"]);
				exit;
			} else {
				$db->rollback();
				setEventMessages($langs->trans("ErrorSavingTemplate"), null, 'errors');
			}
		} else {
			$db->rollback();
			setEventMessages($langs->trans("ErrorCreatingTemplate"), null, 'errors');
		}
	} else {
		$db->rollback();
	}
}

/*
 * View
 */

$form = new Form($db);

$title = $langs->trans("DevTaskTemplates");
$help_url = '';

llxHeader('', $title, $help_url, '', 0, 0, '', '', '', 'mod-proddeviso page-admin');

$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans("BackToModuleList").'</a>';
print load_fiche_titre($title, $linkback, 'title_setup');

$head = proddevisoAdminPrepareHead();
print dol_get_fiche_head($head, 'change_task_templates', $langs->trans("Module104600Name"), -1, 'proddeviso@proddeviso');

// Hardcoded 8 ISO Change Management Phases
$change_phases = array(
	'Change Submission',
	'Initial Review',
	'Impact Assessment',
	'Department Reviews',
	'CCB Decision',
	'Implementation',
	'Verification',
	'Closure'
);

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
		print '<select name="phase_name" class="flat minwidth200" required>';
		print '<option value="">-- '.$langs->trans("Select").' --</option>';
		foreach ($change_phases as $phase) {
			$selected = ($phase_name == $phase) ? ' selected' : '';
			print '<option value="'.$phase.'"'.$selected.'>'.$phase.'</option>';
		}
		print '</select>';
	} else {
		// Get current phase for edit
		$sql = "SELECT phase_name FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template WHERE rowid = ".(int)$id;
		$resql = $db->query($sql);
		if ($resql) {
			$obj = $db->fetch_object($resql);
			print $obj->phase_name;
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
	// List view
	print '<div class="div-table-responsive-no-min">';
	
	foreach ($change_phases as $phase_name) {
		print '<h3>'.$phase_name.'</h3>';
		
		// Get tasks for this phase
		$sql = "SELECT rowid, task_name, description, task_order, is_active";
		$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template";
		$sql .= " WHERE phase_name = '".$db->escape($phase_name)."'";
		$sql .= " AND entity IN (".getEntity('proddeviso').")";
		$sql .= " ORDER BY task_order ASC, rowid ASC";
		
		$resql = $db->query($sql);
		if ($resql) {
			$num = $db->num_rows($resql);
			
			if ($num == 0) {
				print '<div class="opacitymedium">'.$langs->trans("NoTaskTemplates").'</div>';
			} else {
				print '<table class="noborder centpercent">';
				print '<tr class="liste_titre">';
				print '<th class="center" width="40">#</th>';
				print '<th>'.$langs->trans("TaskName").'</th>';
				print '<th>'.$langs->trans("Description").'</th>';
				print '<th class="center" width="60">'.$langs->trans("Active").'</th>';
				print '<th class="center" width="120">'.$langs->trans("Actions").'</th>';
				print '</tr>';
				
				$i = 0;
				while ($obj = $db->fetch_object($resql)) {
					$i++;
					print '<tr class="oddeven">';
					
					// Order
					print '<td class="center">'.$obj->task_order.'</td>';
					
					// Task name
					print '<td><strong>'.$obj->task_name.'</strong></td>';
					
					// Description
					print '<td class="small">'.dol_trunc($obj->description, 100).'</td>';
					
					// Active
					print '<td class="center">';
					print ($obj->is_active ? '<span class="badge badge-status4 badge-status">'.img_picto('', 'tick').'</span>' : '<span class="badge badge-status8 badge-status">-</span>');
					print '</td>';
					
					// Actions
					print '<td class="center nowraponall">';
					
					// Edit
					print '<a class="editfielda" href="'.$_SERVER["PHP_SELF"].'?action=edit&id='.$obj->rowid.'&token='.newToken().'">';
					print img_edit();
					print '</a>';
					
					// Up
					if ($i > 1) {
						print ' <a href="'.$_SERVER["PHP_SELF"].'?action=up&id='.$obj->rowid.'&token='.newToken().'">';
						print img_up();
						print '</a>';
					} else {
						print ' '.img_up('', 'style="opacity:0.3"');
					}
					
					// Down
					if ($i < $num) {
						print ' <a href="'.$_SERVER["PHP_SELF"].'?action=down&id='.$obj->rowid.'&token='.newToken().'">';
						print img_down();
						print '</a>';
					} else {
						print ' '.img_down('', 'style="opacity:0.3"');
					}
					
					// Delete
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
		print '<a class="button button-add" href="'.$_SERVER["PHP_SELF"].'?action=create&phase_name='.urlencode($phase_name).'&token='.newToken().'">';
		print $langs->trans("AddTaskTemplate");
		print '</a>';
		print '</div>';
	}
	
	print '</div>';
}

// Delete confirmation
if ($action == 'delete') {
	print $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$id, $langs->trans("DeleteTaskTemplate"), $langs->trans("ConfirmDeleteTaskTemplate"), 'confirm_delete', '', 0, 1);
}

print dol_get_fiche_end();

llxFooter();
$db->close();
