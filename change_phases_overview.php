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
dol_include_once('/proddeviso/lib/proddeviso.lib.php');

// Load translation files
$langs->loadLangs(array("proddeviso@proddeviso", "admin"));

// Security check
if (!$user->hasRight('proddeviso', 'proddeviso', 'read')) {
	accessforbidden();
}

/*
 * View
 */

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
			print '<tr><td colspan="5" class="center opacitymedium" style="padding: 20px;">';
			print $langs->trans("NoTaskTemplatesForPhase");
			print '</td></tr>';
		} else {
			// Table header for tasks
			print '<tr class="liste_titre">';
			print '<th style="width: 50px;" class="center">#</th>';
			print '<th style="width: 60%;">'.$langs->trans("TaskName").'</th>';
			print '<th style="width: 38%;">'.$langs->trans("Description").'</th>';
			print '<th style="width: 80px;" class="center">'.$langs->trans("Status").'</th>';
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
					$desc = dol_trunc($task->description, 150);
					print dol_escape_htmltag($desc);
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
		$db->free($resql);
	}
	
	print '</table>';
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

print dol_get_fiche_end();

llxFooter();
$db->close();
