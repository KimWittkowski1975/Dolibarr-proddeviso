<?php
/* Copyright (C) 2025 Kim Wittkowski <kim@wittkowski-it.de>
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
 * \file    admin/task_template_sets.php
 * \ingroup proddeviso
 * \brief   Task Template Sets Overview Page
 */

// Load Dolibarr environment
$res = 0;
// Try main.inc.php using relative path
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = @include "../../../main.inc.php";
}
// Include path
if (!$res) {
	die("Include of main fails");
}

global $langs, $user, $conf, $db;

// Libraries
require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.form.class.php';
dol_include_once('/proddeviso/lib/proddeviso.lib.php');

// Translations
$langs->loadLangs(array("admin", "proddeviso@proddeviso"));

// Access control
if (!$user->admin) {
	accessforbidden();
}

// Parameters
$action = GETPOST('action', 'aZ09');
$type = GETPOST('type', 'alpha') ? GETPOST('type', 'alpha') : 'dev';
$template_id = GETPOST('template_id', 'int');

/*
 * Actions
 */

// Delete template set
if ($action == 'confirm_delete' && GETPOST('confirm') == 'yes') {
	$id = GETPOST('id', 'int');
	if ($id > 0) {
		$db->begin();
		
		// Delete lines first
		$sql = "DELETE FROM ".MAIN_DB_PREFIX."proddeviso_".$type."_task_template_set_line";
		$sql .= " WHERE fk_template_set = ".(int)$id;
		$resql = $db->query($sql);
		
		// Delete template set
		if ($resql) {
			$sql = "DELETE FROM ".MAIN_DB_PREFIX."proddeviso_".$type."_task_template_set";
			$sql .= " WHERE rowid = ".(int)$id;
			$resql = $db->query($sql);
		}
		
		if ($resql) {
			$db->commit();
			setEventMessages($langs->trans("TemplateSetDeleted"), null, 'mesgs');
		} else {
			$db->rollback();
			setEventMessages($langs->trans("Error").': '.$db->lasterror(), null, 'errors');
		}
	}
}

/*
 * View
 */

$form = new Form($db);

$page_name = "TaskTemplateSets";
llxHeader('', $langs->trans($page_name));

// Subheader
$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans("BackToModuleList").'</a>';
print load_fiche_titre($langs->trans($page_name), $linkback, 'title_setup');

// Configuration header
$head = proddevisoAdminPrepareHead();
print dol_get_fiche_head($head, 'task_template_sets', $langs->trans("ModuleSetup"), -1, "proddeviso@proddeviso");

print '<div class="fichecenter">';

// Type selection (Development or Change)
print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<div class="div-table-responsive-no-min" style="margin-bottom: 20px;">';
print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<th>'.$langs->trans("TemplateType").'</th>';
print '</tr>';
print '<tr class="oddeven">';
print '<td>';

// Type buttons
print '<div class="inline-block" style="padding: 10px 0;">';
$url_dev = $_SERVER["PHP_SELF"].'?type=dev';
$url_change = $_SERVER["PHP_SELF"].'?type=change';

if ($type == 'dev') {
	print '<a class="butAction" style="margin-right: 10px;" href="'.$url_dev.'">'.$langs->trans("Development").'</a>';
	print '<a class="butActionRefused" style="margin-right: 10px;" href="'.$url_change.'">'.$langs->trans("Changes").'</a>';
} else {
	print '<a class="butActionRefused" style="margin-right: 10px;" href="'.$url_dev.'">'.$langs->trans("Development").'</a>';
	print '<a class="butAction" style="margin-right: 10px;" href="'.$url_change.'">'.$langs->trans("Changes").'</a>';
}
print '</div>';

print '</td>';
print '</tr>';
print '</table>';
print '</div>';

// Template selection dropdown
print '<div class="div-table-responsive-no-min" style="margin-bottom: 20px;">';
print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<th>'.$langs->trans("SelectTemplate").'</th>';
print '</tr>';
print '<tr class="oddeven">';
print '<td>';

// Hidden field to preserve type
print '<input type="hidden" name="type" value="'.$type.'">';

// Get available templates
$sql = "SELECT rowid, template_name, description";
$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_".$type."_task_template_set";
$sql .= " WHERE entity IN (".getEntity('proddeviso').")";
$sql .= " ORDER BY template_name ASC";

$resql = $db->query($sql);
if ($resql) {
	$num = $db->num_rows($resql);
	
	if ($num > 0) {
		print '<select name="template_id" id="template_id" class="flat minwidth300" onchange="this.form.submit()">';
		print '<option value="0">-- '.$langs->trans("SelectTemplate").' --</option>';
		
		while ($obj = $db->fetch_object($resql)) {
			$selected = ($template_id == $obj->rowid) ? ' selected' : '';
			$label = $obj->template_name;
			if (!empty($obj->description)) {
				$label .= ' - '.dol_trunc($obj->description, 50);
			}
			print '<option value="'.$obj->rowid.'"'.$selected.'>'.dol_escape_htmltag($label).'</option>';
		}
		
		print '</select>';
	} else {
		print '<span class="opacitymedium">'.$langs->trans("NoTemplatesAvailable").'</span>';
		print ' <a href="'.DOL_URL_ROOT.'/custom/proddeviso/admin/'.$type.'_task_templates.php" class="button button-add">';
		print $langs->trans("CreateFirstTemplate");
		print '</a>';
	}
	
	$db->free($resql);
} else {
	print '<span class="error">'.$langs->trans("Error").': '.$db->lasterror().'</span>';
}

print '</td>';
print '</tr>';
print '</table>';
print '</div>';

print '</form>';

// Display selected template tasks
if ($template_id > 0) {
	// Get template info
	$sql = "SELECT template_name, description, date_creation";
	$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_".$type."_task_template_set";
	$sql .= " WHERE rowid = ".(int)$template_id;
	$sql .= " AND entity IN (".getEntity('proddeviso').")";
	
	$resql = $db->query($sql);
	if ($resql && $db->num_rows($resql) > 0) {
		$template = $db->fetch_object($resql);
		
		print '<div class="div-table-responsive-no-min" style="margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 5px;">';
		print '<h3 style="margin-top: 0;">'.$langs->trans("TemplateInformation").'</h3>';
		print '<table class="noborder centpercent">';
		print '<tr><td style="width: 150px;"><strong>'.$langs->trans("TemplateName").':</strong></td>';
		print '<td>'.dol_escape_htmltag($template->template_name).'</td></tr>';
		
		if (!empty($template->description)) {
			print '<tr><td><strong>'.$langs->trans("Description").':</strong></td>';
			print '<td>'.dol_escape_htmltag($template->description).'</td></tr>';
		}
		
		print '<tr><td><strong>'.$langs->trans("CreationDate").':</strong></td>';
		print '<td>'.dol_print_date($db->jdate($template->date_creation), 'dayhour').'</td></tr>';
		print '</table>';
		
		// Delete button
		print '<div class="center" style="margin-top: 10px;">';
		print '<a class="button button-delete" href="'.$_SERVER["PHP_SELF"].'?action=delete&type='.$type.'&id='.$template_id.'&token='.newToken().'">';
		print img_delete().' '.$langs->trans("DeleteTemplate");
		print '</a>';
		print '</div>';
		
		print '</div>';
		
		$db->free($resql);
		
		// Get tasks in template grouped by phase
		if ($type == 'dev') {
			// Dev tasks have fk_phase, need to join with phase table
			$sql = "SELECT t.rowid, t.task_name, t.description, t.task_order, t.is_active, p.phase_name";
			$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template as t";
			$sql .= " INNER JOIN ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set_line as l ON l.fk_task_template = t.rowid";
			$sql .= " INNER JOIN ".MAIN_DB_PREFIX."proddeviso_dev_phase as p ON p.rowid = t.fk_phase";
			$sql .= " WHERE l.fk_template_set = ".(int)$template_id;
			$sql .= " AND t.entity IN (".getEntity('proddeviso').")";
			$sql .= " ORDER BY p.phase_order ASC, t.task_order ASC, t.rowid ASC";
		} else {
			// Change tasks have phase_name directly
			$sql = "SELECT t.rowid, t.task_name, t.description, t.task_order, t.phase_name, t.is_active";
			$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_change_task_template as t";
			$sql .= " INNER JOIN ".MAIN_DB_PREFIX."proddeviso_change_task_template_set_line as l ON l.fk_task_template = t.rowid";
			$sql .= " WHERE l.fk_template_set = ".(int)$template_id;
			$sql .= " AND t.entity IN (".getEntity('proddeviso').")";
			$sql .= " ORDER BY t.phase_name ASC, t.task_order ASC, t.rowid ASC";
		}
		
		$resql = $db->query($sql);
		if ($resql) {
			$num = $db->num_rows($resql);
			
			if ($num > 0) {
				$tasks_by_phase = array();
				while ($task = $db->fetch_object($resql)) {
					if (!isset($tasks_by_phase[$task->phase_name])) {
						$tasks_by_phase[$task->phase_name] = array();
					}
					$tasks_by_phase[$task->phase_name][] = $task;
				}
				
				// Display tasks grouped by phase
				foreach ($tasks_by_phase as $phase_name => $tasks) {
					print '<div class="div-table-responsive-no-min" style="margin-bottom: 30px;">';
					print '<table class="noborder centpercent">';
					print '<tr class="liste_titre">';
					print '<th colspan="4" style="font-size: 1.1em;">'.$phase_name.' <span class="opacitymedium">('.count($tasks).' '.$langs->trans("Tasks").')</span></th>';
					print '</tr>';
					print '<tr class="liste_titre">';
					print '<th style="width: 50px;" class="center">#</th>';
					print '<th style="width: 40%;">'.$langs->trans("TaskName").'</th>';
					print '<th>'.$langs->trans("Description").'</th>';
					print '<th style="width: 80px;" class="center">'.$langs->trans("Status").'</th>';
					print '</tr>';
					
					foreach ($tasks as $task) {
						print '<tr class="oddeven">';
						
						// Task order
						print '<td class="center">'.$task->task_order.'</td>';
						
						// Task name
						print '<td><strong>'.dol_escape_htmltag($task->task_name).'</strong></td>';
						
						// Description
						print '<td class="small">';
						if (!empty($task->description)) {
							$desc = dol_trunc($task->description, 120);
							print '<span title="'.dol_escape_htmltag($task->description).'">'.dol_escape_htmltag($desc).'</span>';
						} else {
							print '<span class="opacitymedium">-</span>';
						}
						print '</td>';
						
						// Active status
						print '<td class="center">';
						if ($task->is_active) {
							print '<span class="badge badge-status4 badge-status">'.img_picto('', 'tick').' '.$langs->trans("Active").'</span>';
						} else {
							print '<span class="badge badge-status8 badge-status">'.$langs->trans("Inactive").'</span>';
						}
						print '</td>';
						
						print '</tr>';
					}
					
					print '</table>';
					print '</div>';
				}
				
				// Summary
				print '<div class="div-table-responsive-no-min">';
				print '<table class="noborder centpercent">';
				print '<tr class="liste_titre">';
				print '<th colspan="2">'.$langs->trans("Summary").'</th>';
				print '</tr>';
				print '<tr class="oddeven">';
				print '<td style="width: 50%;">'.$langs->trans("TotalPhases").'</td>';
				print '<td style="width: 50%;"><strong>'.count($tasks_by_phase).'</strong></td>';
				print '</tr>';
				print '<tr class="oddeven">';
				print '<td>'.$langs->trans("TotalTasksInTemplate").'</td>';
				print '<td><strong>'.$num.'</strong></td>';
				print '</tr>';
				print '</table>';
				print '</div>';
				
			} else {
				print '<div class="info">'.$langs->trans("NoTasksInTemplate").'</div>';
			}
			
			$db->free($resql);
		} else {
			setEventMessages($langs->trans("Error").': '.$db->lasterror(), null, 'errors');
		}
	} else {
		print '<div class="warning">'.$langs->trans("TemplateNotFound").'</div>';
	}
}

print '</div>';

// Delete confirmation
if ($action == 'delete') {
	$formconfirm = $form->formconfirm(
		$_SERVER["PHP_SELF"].'?type='.$type.'&id='.GETPOST('id', 'int').'&template_id='.$template_id,
		$langs->trans("DeleteTemplate"),
		$langs->trans("ConfirmDeleteTemplate"),
		'confirm_delete',
		'',
		0,
		1
	);
	print $formconfirm;
}

print dol_get_fiche_end();

llxFooter();
$db->close();
