<?php
/* Copyright (C) ---Replace with your own copyright and developer email---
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
 * \file    htdocs/modulebuilder/template/lib/proddeviso.lib.php
 * \ingroup proddeviso
 * \brief   Library files with common functions for ProdDevISO
 */

/**
 * Prepare admin pages header
 *
 * @return array<array{string,string,string}>
 */
function proddevisoAdminPrepareHead()
{
	global $langs, $conf;

	$langs->load("proddeviso@proddeviso");

	$h = 0;
	$head = array();

	$head[$h][0] = dol_buildpath("/proddeviso/dev_phases_overview.php", 1);
	$head[$h][1] = $langs->trans("DevPhasesOverview");
	$head[$h][2] = 'dev_phases_overview';
	$h++;

	$head[$h][0] = dol_buildpath("/proddeviso/admin/dev_task_templates.php", 1);
	$head[$h][1] = $langs->trans("DevTaskTemplates");
	$head[$h][2] = 'dev_task_templates';
	$h++;

	$head[$h][0] = dol_buildpath("/proddeviso/admin/dev_project_extrafields.php", 1);
	$head[$h][1] = $langs->trans("ExtrafieldProjects");
	$head[$h][2] = 'dev_project_extrafields';
	$h++;

	$head[$h][0] = dol_buildpath("/proddeviso/admin/dev_task_extrafields.php", 1);
	$head[$h][1] = $langs->trans("ExtrafieldTasks");
	$head[$h][2] = 'dev_task_extrafields';
	$h++;

	$head[$h][0] = dol_buildpath("/proddeviso/change_phases_overview.php", 1);
	$head[$h][1] = $langs->trans("ChangePhasesOverview");
	$head[$h][2] = 'change_phases_overview';
	$h++;

	$head[$h][0] = dol_buildpath("/proddeviso/admin/change_task_templates.php", 1);
	$head[$h][1] = $langs->trans("ChangeTaskTemplates");
	$head[$h][2] = 'change_task_templates';
	$h++;

	$head[$h][0] = dol_buildpath("/proddeviso/admin/task_template_sets.php", 1);
	$head[$h][1] = $langs->trans("TaskTemplateSets");
	$head[$h][2] = 'task_template_sets';
	$h++;

	$head[$h][0] = dol_buildpath("/proddeviso/admin/about.php", 1);
	$head[$h][1] = $langs->trans("About");
	$head[$h][2] = 'about';
	$h++;

	complete_head_from_modules($conf, $langs, null, $head, $h, 'proddeviso@proddeviso');
	complete_head_from_modules($conf, $langs, null, $head, $h, 'proddeviso@proddeviso', 'remove');

	return $head;
}

/**
 * Prepare array of tabs for DevProject
 *
 * @param   DevProject  $object     DevProject object
 * @return  array                   Array of tabs
 */
function devproject_prepare_head($object)
{
	global $langs, $conf, $db;

	$langs->load("proddeviso@proddeviso");

	$h = 0;
	$head = array();

	$head[$h][0] = dol_buildpath("/custom/proddeviso/dev_project_card.php", 1).'?id='.$object->id;
	$head[$h][1] = $langs->trans("DevProject");
	$head[$h][2] = 'card';
	$h++;

	// Notes tab
	if (isset($object->fields['note_public']) || isset($object->fields['note_private'])) {
		$nbNote = 0;
		if (!empty($object->note_private)) {
			$nbNote++;
		}
		if (!empty($object->note_public)) {
			$nbNote++;
		}
		$head[$h][0] = dol_buildpath('/custom/proddeviso/dev_project_note.php', 1).'?id='.$object->id;
		$head[$h][1] = $langs->trans('Notes');
		if ($nbNote > 0) {
			$head[$h][1] .= (!getDolGlobalString('MAIN_OPTIMIZEFORTEXTBROWSER') ? '<span class="badge marginleftonlyshort">'.$nbNote.'</span>' : '');
		}
		$head[$h][2] = 'note';
		$h++;
	}

	// Documents tab
	require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
	require_once DOL_DOCUMENT_ROOT.'/core/class/link.class.php';
	$upload_dir = $conf->proddeviso->dir_output."/dev_project/".dol_sanitizeFileName($object->ref);
	$nbFiles = count(dol_dir_list($upload_dir, 'files', 0, '', '(\.meta|_preview.*\.png)$'));
	$nbLinks = Link::count($db, $object->element, $object->id);
	$head[$h][0] = dol_buildpath("/custom/proddeviso/dev_project_document.php", 1).'?id='.$object->id;
	$head[$h][1] = $langs->trans('Documents');
	if (($nbFiles + $nbLinks) > 0) {
		$head[$h][1] .= (!getDolGlobalString('MAIN_OPTIMIZEFORTEXTBROWSER') ? '<span class="badge marginleftonlyshort">'.($nbFiles + $nbLinks).'</span>' : '');
	}
	$head[$h][2] = 'document';
	$h++;

	complete_head_from_modules($conf, $langs, $object, $head, $h, 'proddeviso@proddeviso');
	complete_head_from_modules($conf, $langs, $object, $head, $h, 'proddeviso@proddeviso', 'remove');

	return $head;
}

/**
 * Get phase status color
 *
 * @param   int     $percent    Percentage complete
 * @param   bool    $complete   Is phase complete
 * @return  string              Color code
 */
function getPhaseStatusColor($percent, $complete)
{
	if ($complete) {
		return '#28a745'; // Green
	} elseif ($percent > 0) {
		return '#ffc107'; // Yellow
	} else {
		return '#ccc'; // Gray
	}
}

/**
 * Get task status icon
 *
 * @param   int     $status     Task status
 * @return  string              Icon HTML
 */
function getTaskStatusIcon($status)
{
	global $langs;
	
	$icons = array(
		0 => 'fa-circle-o',      // Not Started
		1 => 'fa-play-circle',   // In Progress
		2 => 'fa-eye',           // Under Review
		3 => 'fa-check-circle',  // Completed
		9 => 'fa-ban'            // Blocked
	);
	
	$colors = array(
		0 => '#ccc',
		1 => '#007bff',
		2 => '#ffc107',
		3 => '#28a745',
		9 => '#dc3545'
	);
	
	$icon = isset($icons[$status]) ? $icons[$status] : 'fa-circle';
	$color = isset($colors[$status]) ? $colors[$status] : '#ccc';
	
	return '<i class="fa '.$icon.'" style="color:'.$color.';"></i>';
}
