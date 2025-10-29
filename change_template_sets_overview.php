<?php
/* Copyright (C) 2025 Kim Wittkowski <kim.wittkowski@gmx.de>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

/**
 * \file       change_template_sets_overview.php
 * \ingroup    proddeviso
 * \brief      Overview page showing all change request template sets
 */

// Load Dolibarr environment
$res = 0;
if (!$res && file_exists("../main.inc.php")) {
	$res = @include "../main.inc.php";
}
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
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

// Get parameters
$template_id = GETPOST('template_id', 'int');

/*
 * View
 */

$form = new Form($db);
$title = $langs->trans("ChangeRequestTemplates");

llxHeader('', $title, '');

$linkback = '<a href="'.dol_buildpath('/custom/proddeviso/change_phases_overview.php', 1).'">'.$langs->trans("BackToPhaseOverview").'</a>';
print load_fiche_titre($title, $linkback, 'title_setup');

$head = proddevisoAdminPrepareHead();
print dol_get_fiche_head($head, 'change_template_sets', $langs->trans("Module104600Name"), -1, 'proddeviso@proddeviso');

print '<div class="info">';
print $langs->trans("ChangeTemplateSetOverviewDesc");
print '</div>';

// Get all template sets for change requests
$sql = "SELECT ts.rowid, ts.template_name, ts.description, ts.date_creation, ts.fk_user_creat,";
$sql .= " COUNT(tsl.fk_task_template) as task_count";
$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set as ts";
$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set_line as tsl ON tsl.fk_template_set = ts.rowid";
$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."proddeviso_dev_task_template as tt ON tt.rowid = tsl.fk_task_template";
$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."proddeviso_dev_phase as p ON p.rowid = tt.fk_phase";
$sql .= " WHERE ts.entity IN (".getEntity('proddeviso').")";
$sql .= " AND p.phase_type = 'change'";
$sql .= " GROUP BY ts.rowid";
$sql .= " ORDER BY ts.template_name ASC";

$resql = $db->query($sql);
if ($resql) {
	$num = $db->num_rows($resql);
	
	// Template Sets List
	print '<div class="div-table-responsive-no-min" style="margin-bottom: 30px;">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans("TemplateName").'</th>';
	print '<th class="center">'.$langs->trans("TaskCount").'</th>';
	print '<th>'.$langs->trans("CreatedBy").'</th>';
	print '<th class="center">'.$langs->trans("DateCreation").'</th>';
	print '<th class="right">'.$langs->trans("Action").'</th>';
	print '</tr>';
	
	if ($num == 0) {
		print '<tr><td colspan="5" class="center opacitymedium">';
		print $langs->trans("NoTemplatesFound");
		print '</td></tr>';
	} else {
		$i = 0;
		while ($obj = $db->fetch_object($resql)) {
			$i++;
			print '<tr class="oddeven">';
			
			// Template name
			print '<td><strong>';
			print '<a href="'.$_SERVER["PHP_SELF"].'?template_id='.$obj->rowid.'">';
			print dol_escape_htmltag($obj->template_name);
			print '</a>';
			print '</strong></td>';
			
			// Task count
			print '<td class="center">';
			print '<span class="badge badge-info">'.(int)$obj->task_count.' '.$langs->trans("Tasks").'</span>';
			print '</td>';
			
			// Created by
			print '<td>';
			if ($obj->fk_user_creat > 0) {
				$usertmp = new User($db);
				$usertmp->fetch($obj->fk_user_creat);
				print $usertmp->getNomUrl(1);
			}
			print '</td>';
			
			// Date creation
			print '<td class="center">'.dol_print_date($db->jdate($obj->date_creation), 'day').'</td>';
			
			// Actions
			print '<td class="right nowraponall">';
			print '<a class="butAction" href="'.$_SERVER["PHP_SELF"].'?template_id='.$obj->rowid.'">';
			print $langs->trans("ViewDetails");
			print '</a>';
			print '</td>';
			
			print '</tr>';
		}
	}
	
	print '</table>';
	print '</div>';
	
	$db->free($resql);
}

// Show template details if selected
if ($template_id > 0) {
	// Get template info
	$sql = "SELECT ts.rowid, ts.template_name, ts.description";
	$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set as ts";
	$sql .= " WHERE ts.rowid = ".(int)$template_id;
	$sql .= " AND ts.entity IN (".getEntity('proddeviso').")";
	
	$resql = $db->query($sql);
	if ($resql && $db->num_rows($resql) > 0) {
		$template = $db->fetch_object($resql);
		
		print '<h2>'.$langs->trans("TemplateDetails").': '.dol_escape_htmltag($template->template_name).'</h2>';
		
		// Get phases and tasks for this template (only change phases)
		$sql = "SELECT p.rowid as phase_id, p.phase_name, p.phase_order,";
		$sql .= " tt.rowid as task_id, tt.task_order, tt.task_name, tt.description";
		$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set_line as tsl";
		$sql .= " INNER JOIN ".MAIN_DB_PREFIX."proddeviso_dev_task_template as tt ON tt.rowid = tsl.fk_task_template";
		$sql .= " INNER JOIN ".MAIN_DB_PREFIX."proddeviso_dev_phase as p ON p.rowid = tt.fk_phase";
		$sql .= " WHERE tsl.fk_template_set = ".(int)$template_id;
		$sql .= " AND p.phase_type = 'change'";
		$sql .= " ORDER BY p.phase_order ASC, tt.task_order ASC";
		
		$resql2 = $db->query($sql);
		if ($resql2) {
			// Group tasks by phase
			$phases_tasks = array();
			while ($obj = $db->fetch_object($resql2)) {
				if (!isset($phases_tasks[$obj->phase_id])) {
					$phases_tasks[$obj->phase_id] = array(
						'phase_name' => $obj->phase_name,
						'phase_order' => $obj->phase_order,
						'tasks' => array()
					);
				}
				$phases_tasks[$obj->phase_id]['tasks'][] = $obj;
			}
			
			// Display phases and tasks
			foreach ($phases_tasks as $phase_id => $phase_data) {
				print '<div class="div-table-responsive-no-min" style="margin-bottom: 20px;">';
				print '<table class="noborder centpercent">';
				print '<tr class="liste_titre">';
				print '<th colspan="3">';
				print '<span style="font-size: 1.1em;">'.($phase_data['phase_order']).'. '.$phase_data['phase_name'].'</span>';
				print ' <span class="badge badge-info">'.count($phase_data['tasks']).' '.$langs->trans("Tasks").'</span>';
				print '</th>';
				print '</tr>';
				
				print '<tr class="liste_titre">';
				print '<th style="width: 50px;" class="center">#</th>';
				print '<th style="width: 50%;">'.$langs->trans("TaskName").'</th>';
				print '<th style="width: 50%;">'.$langs->trans("Description").'</th>';
				print '</tr>';
				
				foreach ($phase_data['tasks'] as $task) {
					print '<tr class="oddeven">';
					print '<td class="center">'.$task->task_order.'</td>';
					print '<td><strong>'.dol_escape_htmltag($task->task_name).'</strong></td>';
					print '<td class="small">';
					if (!empty($task->description)) {
						print dol_escape_htmltag($task->description);
					} else {
						print '<span class="opacitymedium">-</span>';
					}
					print '</td>';
					print '</tr>';
				}
				
				print '</table>';
				print '</div>';
			}
			
			$db->free($resql2);
		}
		
		$db->free($resql);
	}
}

print dol_get_fiche_end();

llxFooter();
$db->close();
