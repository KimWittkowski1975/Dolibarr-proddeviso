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
print $langs->trans("DevelopmentPhasesOverviewDesc").'<br>';
print $langs->trans("SelectTasksForTemplate");
print '</div>';

// Form for template creation
print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="action" value="save_template">';

// Get all phases with their tasks
$sql = "SELECT p.rowid, p.phase_code, p.phase_name, p.phase_order, p.description, p.is_active";
$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_phase as p";
$sql .= " WHERE p.entity IN (".getEntity('proddeviso').")";
$sql .= " ORDER BY p.phase_order ASC";

$resql = $db->query($sql);
if ($resql) {
	$num_phases = $db->num_rows($resql);
	
	if ($num_phases == 0) {
		print '<div class="warning">'.$langs->trans("NoPhasesDefined").'</div>';
	} else {
		$total_tasks = 0;
		$total_active_tasks = 0;
		
		while ($phase = $db->fetch_object($resql)) {
			// Phase header
			print '<div class="div-table-responsive-no-min" style="margin-bottom: 30px;">';
			print '<table class="noborder centpercent">';
			print '<tr class="liste_titre">';
			print '<th style="width: 30px;"><input type="checkbox" class="phase-checkbox" data-phase="'.$phase->rowid.'"></th>';
			print '<th colspan="5">';
			print '<span style="font-size: 1.2em;">'.($phase->phase_order).'. '.$phase->phase_name.'</span>';
			print ' <span class="opacitymedium">('.$phase->phase_code.')</span>';
			if (!$phase->is_active) {
				print ' <span class="badge badge-status8">'.dol_escape_htmltag($langs->trans("Inactive")).'</span>';
			}
			print '</th>';
			print '</tr>';
			
			// Phase description
			if (!empty($phase->description)) {
				print '<tr><td colspan="6" class="opacitymedium" style="padding: 10px;">';
				print dol_htmlentitiesbr($phase->description);
				print '</td></tr>';
			}
			
			// Get tasks for this phase
			$sql2 = "SELECT t.rowid, t.task_order, t.task_name, t.description, t.is_active";
			$sql2 .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template as t";
			$sql2 .= " WHERE t.fk_phase = ".(int)$phase->rowid;
			$sql2 .= " AND t.entity IN (".getEntity('proddeviso').")";
			$sql2 .= " ORDER BY t.task_order ASC, t.rowid ASC";
			
			$resql2 = $db->query($sql2);
			if ($resql2) {
				$num_tasks = $db->num_rows($resql2);
				$total_tasks += $num_tasks;
				
				if ($num_tasks == 0) {
					print '<tr><td colspan="6" class="center opacitymedium" style="padding: 20px;">';
					print $langs->trans("NoTaskTemplatesForPhase");
					print '</td></tr>';
				} else {
					$i = 0;
					while ($task = $db->fetch_object($resql2)) {
						$i++;
						if ($task->is_active) {
							$total_active_tasks++;
						}
						
						print '<tr class="oddeven phase-'.$phase->rowid.'-task">';
						
						// Checkbox
						print '<td class="center">';
						print '<input type="checkbox" name="selected_tasks[]" value="'.$task->rowid.'" class="task-checkbox phase-'.$phase->rowid.'-checkbox">';
						print '</td>';
						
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
				}
				$db->free($resql2);
			}
			
			print '</table>';
			print '</div>';
		}
		
		// Template saving section
		print '<div class="div-table-responsive-no-min" style="margin-bottom: 30px; background: #f8f9fa; padding: 20px; border-radius: 5px;">';
		print '<h3>'.$langs->trans("SaveAsTemplate").'</h3>';
		print '<table class="noborder centpercent">';
		print '<tr>';
		print '<td style="width: 200px;"><label for="template_name"><strong>'.$langs->trans("TemplateName").'</strong> *</label></td>';
		print '<td>';
		print '<input type="text" name="template_name" id="template_name" class="flat minwidth300" required maxlength="100" placeholder="'.$langs->trans("EnterTemplateName").'">';
		print '</td>';
		print '</tr>';
		print '<tr>';
		print '<td colspan="2" class="center" style="padding-top: 15px;">';
		print '<input type="submit" class="button" value="'.$langs->trans("SaveTemplate").'" id="save_template_btn">';
		print ' &nbsp; ';
		print '<input type="button" class="button button-cancel" value="'.$langs->trans("Cancel").'" onclick="location.href=\''.$_SERVER["PHP_SELF"].'\'">';
		print '</td>';
		print '</tr>';
		print '</table>';
		print '<div id="selected_count" style="margin-top: 10px; text-align: center; font-weight: bold;"></div>';
		print '</div>';
		
		// Summary statistics
		print '<div class="fichecenter">';
		print '<div class="div-table-responsive-no-min">';
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th colspan="2">'.$langs->trans("Summary").'</th>';
		print '</tr>';
		print '<tr class="oddeven">';
		print '<td width="50%">'.$langs->trans("TotalPhases").'</td>';
		print '<td width="50%"><strong>'.$num_phases.'</strong></td>';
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
	
	$db->free($resql);
} else {
	print '<div class="error">'.$db->lasterror().'</div>';
}

print '</form>';

// JavaScript for checkbox selection
print '<script type="text/javascript">
$(document).ready(function() {
	// Phase checkbox handler
	$(".phase-checkbox").on("change", function() {
		var phaseId = $(this).data("phase");
		var checked = $(this).prop("checked");
		$(".phase-" + phaseId + "-checkbox").prop("checked", checked);
		updateSelectedCount();
	});
	
	// Task checkbox handler
	$(".task-checkbox").on("change", function() {
		updateSelectedCount();
	});
	
	// Update selected count
	function updateSelectedCount() {
		var count = $(".task-checkbox:checked").length;
		if (count > 0) {
			$("#selected_count").html("'.$langs->trans("SelectedTasks").': <span style=\"color: #28a745;\">" + count + "</span>");
			$("#save_template_btn").prop("disabled", false);
		} else {
			$("#selected_count").html("<span style=\"color: #dc3545;\">'.$langs->trans("NoTasksSelected").'</span>");
			$("#save_template_btn").prop("disabled", true);
		}
	}
	
	// Initial count
	updateSelectedCount();
});
</script>';

print dol_get_fiche_end();

llxFooter();
$db->close();
