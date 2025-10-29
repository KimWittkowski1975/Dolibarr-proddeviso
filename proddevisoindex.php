<?php
/* Copyright (C) 2001-2005  Rodolphe Quiedeville    <rodolphe@quiedeville.org>
 * Copyright (C) 2004-2015  Laurent Destailleur     <eldy@users.sourceforge.net>
 * Copyright (C) 2005-2012  Regis Houssin           <regis.houssin@inodbox.com>
 * Copyright (C) 2015       Jean-François Ferry     <jfefe@aternatik.fr>
 * Copyright (C) 2024       Frédéric France         <frederic.france@free.fr>
 * Copyright (C) ---Replace with your own copyright and developer email---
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
 *	\file       htdocs/modulebuilder/template/proddevisoindex.php
 *	\ingroup    proddeviso
 *	\brief      Home page of proddeviso top menu
 */

// Load Dolibarr environment
$res = 0;
// Try main.inc.php into web root known defined into CONTEXT_DOCUMENT_ROOT (not always defined)
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) {
	$res = @include $_SERVER["CONTEXT_DOCUMENT_ROOT"]."/main.inc.php";
}
// Try main.inc.php into web root detected using web root calculated from SCRIPT_FILENAME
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
// Try main.inc.php using relative path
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
dol_include_once('/proddeviso/class/dev_project.class.php');
dol_include_once('/proddeviso/class/change_request.class.php');

/**
 * @var Conf $conf
 * @var DoliDB $db
 * @var HookManager $hookmanager
 * @var Translate $langs
 * @var User $user
 */

// Load translation files required by the page
$langs->loadLangs(array("proddeviso@proddeviso"));

$action = GETPOST('action', 'aZ09');

$now = dol_now();
$max = getDolGlobalInt('MAIN_SIZE_SHORTLIST_LIMIT', 5);

// Security check - Protection if external user
$socid = GETPOSTINT('socid');
if (!empty($user->socid) && $user->socid > 0) {
	$action = '';
	$socid = $user->socid;
}

// Initialize a technical object to manage hooks. Note that conf->hooks_modules contains array
//$hookmanager->initHooks(array($object->element.'index'));

// Security check (enable the most restrictive one)
//if ($user->socid > 0) accessforbidden();
//if ($user->socid > 0) $socid = $user->socid;
//if (!isModEnabled('proddeviso')) {
//	accessforbidden('Module not enabled');
//}
//if (! $user->hasRight('proddeviso', 'dev_project', 'read')) {
//	accessforbidden();
//}
//restrictedArea($user, 'proddeviso', 0, 'proddeviso_dev_project', 'dev_project', '', 'rowid');
//if (empty($user->admin)) {
//	accessforbidden('Must be admin');
//}


/*
 * Actions
 */

// None


/*
 * View
 */

$form = new Form($db);
$formfile = new FormFile($db);

llxHeader("", $langs->trans("ProdDevISOArea"), '', '', 0, 0, '', '', '', 'mod-proddeviso page-index');

print load_fiche_titre($langs->trans("ProdDevISOArea"), '', 'proddeviso.png@proddeviso');

// Quick Action Cards at the top
print '<div class="fichecenter" style="margin-bottom: 30px;">';
print '<div style="display: flex; gap: 20px; flex-wrap: wrap;">';

// Card 1: New Development Project
print '<div style="flex: 1; min-width: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; padding: 25px; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">';
print '<h3 style="margin: 0 0 10px 0; color: white;">'.img_picto('', 'fa-rocket', 'style="font-size: 2em;"').' '.$langs->trans("NewDevelopmentProject").'</h3>';
print '<p style="margin: 0 0 15px 0; opacity: 0.9;">'.$langs->trans("StartNewProductDevelopment").'</p>';
if ($user->hasRight('proddeviso', 'proddeviso', 'write')) {
	print '<a href="'.dol_buildpath('/custom/proddeviso/dev_project_card.php?action=create', 1).'" class="button" style="background: white; color: #667eea; border: none; padding: 10px 20px; font-weight: bold;">';
	print $langs->trans("StartProject").' →</a>';
} else {
	print '<span style="opacity: 0.6;">'.$langs->trans("NoPermission").'</span>';
}
print '</div>';

// Card 2: New Change Request
print '<div style="flex: 1; min-width: 300px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 10px; padding: 25px; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">';
print '<h3 style="margin: 0 0 10px 0; color: white;">'.img_picto('', 'fa-file-signature', 'style="font-size: 2em;"').' '.$langs->trans("NewChangeRequest").'</h3>';
print '<p style="margin: 0 0 15px 0; opacity: 0.9;">'.$langs->trans("InitiateChangeManagement").'</p>';
if ($user->hasRight('proddeviso', 'changerequest', 'write')) {
	print '<a href="'.dol_buildpath('/custom/proddeviso/change_request_card.php?action=create', 1).'" class="button" style="background: white; color: #f5576c; border: none; padding: 10px 20px; font-weight: bold;">';
	print $langs->trans("CreateChangeRequest").' →</a>';
} else {
	print '<span style="opacity: 0.6;">'.$langs->trans("NoPermission").'</span>';
}
print '</div>';

// Card 3: View All
print '<div style="flex: 1; min-width: 300px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 10px; padding: 25px; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">';
print '<h3 style="margin: 0 0 10px 0; color: white;">'.img_picto('', 'fa-list', 'style="font-size: 2em;"').' '.$langs->trans("ViewAll").'</h3>';
print '<p style="margin: 0 0 15px 0; opacity: 0.9;">'.$langs->trans("BrowseAllRecords").'</p>';
print '<a href="'.dol_buildpath('/custom/proddeviso/dev_project_list.php', 1).'" class="button" style="background: white; color: #4facfe; border: none; padding: 10px 20px; font-weight: bold; margin-right: 10px;">';
print $langs->trans("Projects").'</a>';
print '<a href="'.dol_buildpath('/custom/proddeviso/change_request_list.php', 1).'" class="button" style="background: white; color: #4facfe; border: none; padding: 10px 20px; font-weight: bold;">';
print $langs->trans("Changes").'</a>';
print '</div>';

print '</div>';
print '</div>';

print '<div class="fichecenter"><div class="fichethirdleft">';

// Draft Projects (Status = 0)
if ($user->hasRight('proddeviso', 'dev_project', 'read')) {
	$sql = "SELECT p.rowid, p.ref, p.label, p.fk_product, p.date_start, p.status";
	$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_project as p";
	$sql .= " WHERE p.entity IN (".getEntity('proddeviso_dev_project').")";
	$sql .= " AND p.status = 0"; // Draft
	if ($socid) {
		$sql .= " AND p.fk_soc = ".((int) $socid);
	}
	$sql .= " ORDER BY p.date_creation DESC";
	$sql .= $db->plimit($max, 0);

	$resql = $db->query($sql);
	if ($resql) {
		$num = $db->num_rows($resql);
		
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th colspan="3">'.$langs->trans("DraftProjects");
		if ($num) {
			print '<span class="badge marginleftonlyshort">'.$num.'</span>';
		}
		print '</th></tr>';

		if ($num > 0) {
			$i = 0;
			$projectstatic = new DevProject($db);
			while ($i < $num) {
				$obj = $db->fetch_object($resql);
				
				$projectstatic->id = $obj->rowid;
				$projectstatic->ref = $obj->ref;
				$projectstatic->label = $obj->label;
				$projectstatic->status = $obj->status;
				
				print '<tr class="oddeven">';
				print '<td class="nowrap">'.$projectstatic->getNomUrl(1).'</td>';
				print '<td>'.dol_escape_htmltag($obj->label).'</td>';
				print '<td class="right nowrap">'.dol_print_date($db->jdate($obj->date_start), 'day').'</td>';
				print '</tr>';
				$i++;
			}
		} else {
			print '<tr class="oddeven"><td colspan="3" class="opacitymedium">'.$langs->trans("None").'</td></tr>';
		}
		print '</table><br>';
		$db->free($resql);
	}
}

// Projects in Progress (Status = 1)
if ($user->hasRight('proddeviso', 'dev_project', 'read')) {
	$sql = "SELECT p.rowid, p.ref, p.label, p.fk_product, p.date_start, p.status";
	$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_project as p";
	$sql .= " WHERE p.entity IN (".getEntity('proddeviso_dev_project').")";
	$sql .= " AND p.status = 1"; // In Progress
	if ($socid) {
		$sql .= " AND p.fk_soc = ".((int) $socid);
	}
	$sql .= " ORDER BY p.date_start DESC";
	$sql .= $db->plimit($max, 0);

	$resql = $db->query($sql);
	if ($resql) {
		$num = $db->num_rows($resql);
		
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th colspan="3">'.$langs->trans("ProjectsInProgress");
		if ($num) {
			print '<span class="badge marginleftonlyshort">'.$num.'</span>';
		}
		print '</th></tr>';

		if ($num > 0) {
			$i = 0;
			$projectstatic = new DevProject($db);
			while ($i < $num) {
				$obj = $db->fetch_object($resql);
				
				$projectstatic->id = $obj->rowid;
				$projectstatic->ref = $obj->ref;
				$projectstatic->label = $obj->label;
				$projectstatic->status = $obj->status;
				
				print '<tr class="oddeven">';
				print '<td class="nowrap">'.$projectstatic->getNomUrl(1).'</td>';
				print '<td>'.dol_escape_htmltag($obj->label).'</td>';
				print '<td class="right nowrap">'.dol_print_date($db->jdate($obj->date_start), 'day').'</td>';
				print '</tr>';
				$i++;
			}
		} else {
			print '<tr class="oddeven"><td colspan="3" class="opacitymedium">'.$langs->trans("None").'</td></tr>';
		}
		print '</table><br>';
		$db->free($resql);
	}
}

// Open Change Requests (Status = 1 = Submitted)
if ($user->hasRight('proddeviso', 'changerequest', 'read')) {
	$sql = "SELECT c.rowid, c.ref, c.title, c.priority, c.request_date, c.status, c.current_phase";
	$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_change_request as c";
	$sql .= " WHERE c.entity IN (".getEntity('proddeviso').")";
	$sql .= " AND c.status IN (1, 2)"; // Submitted or Under Review
	$sql .= " ORDER BY c.priority DESC, c.request_date DESC";
	$sql .= $db->plimit($max, 0);

	$resql = $db->query($sql);
	if ($resql) {
		$num = $db->num_rows($resql);
		
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th colspan="4">'.$langs->trans("OpenChangeRequests");
		if ($num) {
			print '<span class="badge marginleftonlyshort">'.$num.'</span>';
		}
		print '</th></tr>';

		if ($num > 0) {
			$i = 0;
			$changerequeststatic = new ChangeRequest($db);
			while ($i < $num) {
				$obj = $db->fetch_object($resql);
				
				$changerequeststatic->id = $obj->rowid;
				$changerequeststatic->ref = $obj->ref;
				$changerequeststatic->title = $obj->title;
				$changerequeststatic->status = $obj->status;
				
				print '<tr class="oddeven">';
				print '<td class="nowrap">'.$changerequeststatic->getNomUrl(1).'</td>';
				print '<td>'.dol_trunc($obj->title, 60).'</td>';
				
				// Priority badge
				print '<td class="center nowrap">';
				$priority_colors = array(1 => 'status1', 2 => 'status4', 3 => 'status7', 4 => 'status8');
				$priority_labels = array(1 => 'Low', 2 => 'Medium', 3 => 'High', 4 => 'Critical');
				print '<span class="badge badge-'.$priority_colors[$obj->priority].'">'.$langs->trans($priority_labels[$obj->priority]).'</span>';
				print '</td>';
				
				print '<td class="right nowrap">'.dol_print_date($db->jdate($obj->request_date), 'day').'</td>';
				print '</tr>';
				$i++;
			}
		} else {
			print '<tr class="oddeven"><td colspan="4" class="opacitymedium">'.$langs->trans("None").'</td></tr>';
		}
		print '</table><br>';
		$db->free($resql);
	}
}

/* BEGIN MODULEBUILDER DRAFT DEVPROJECT
// Draft DevProject
if (isModEnabled('proddeviso') && $user->hasRight('proddeviso', 'read')) {
	$langs->load("orders");

	$sql = "SELECT c.rowid, c.ref, c.ref_client, c.total_ht, c.tva as total_tva, c.total_ttc, s.rowid as socid, s.nom as name, s.client, s.canvas";
	$sql.= ", s.code_client";
	$sql.= " FROM ".$db->prefix()."commande as c";
	$sql.= ", ".$db->prefix()."societe as s";
	$sql.= " WHERE c.fk_soc = s.rowid";
	$sql.= " AND c.fk_statut = 0";
	$sql.= " AND c.entity IN (".getEntity('commande').")";
	if ($socid)	$sql.= " AND c.fk_soc = ".((int) $socid);

	$resql = $db->query($sql);
	if ($resql)
	{
		$total = 0;
		$num = $db->num_rows($resql);

		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th colspan="3">'.$langs->trans("DraftDevProjects").($num?'<span class="badge marginleftonlyshort">'.$num.'</span>':'').'</th></tr>';

		$var = true;
		if ($num > 0)
		{
			$i = 0;
			while ($i < $num)
			{

				$obj = $db->fetch_object($resql);
				print '<tr class="oddeven"><td class="nowrap">';

				$dev_projectstatic->id=$obj->rowid;
				$dev_projectstatic->ref=$obj->ref;
				$dev_projectstatic->ref_client=$obj->ref_client;
				$dev_projectstatic->total_ht = $obj->total_ht;
				$dev_projectstatic->total_tva = $obj->total_tva;
				$dev_projectstatic->total_ttc = $obj->total_ttc;

				print $dev_projectstatic->getNomUrl(1);
				print '</td>';
				print '<td class="nowrap">';
				print '</td>';
				print '<td class="right" class="nowrap">'.price($obj->total_ttc).'</td></tr>';
				$i++;
				$total += $obj->total_ttc;
			}
			if ($total>0)
			{

				print '<tr class="liste_total"><td>'.$langs->trans("Total").'</td><td colspan="2" class="right">'.price($total)."</td></tr>";
			}
		}
		else
		{

			print '<tr class="oddeven"><td colspan="3" class="opacitymedium">'.$langs->trans("NoOrder").'</td></tr>';
		}
		print "</table><br>";

		$db->free($resql);
	}
	else
	{
		dol_print_error($db);
	}
}
END MODULEBUILDER DRAFT DEVPROJECT */


print '</div><div class="fichetwothirdright">';

// Extended Statistics Box
print '<div class="box" style="padding: 15px; margin-bottom: 20px; background: linear-gradient(to right, #f8f9fa, #e9ecef); border-radius: 8px;">';
print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<th colspan="3" style="text-align: center; font-size: 1.1em;">';
print img_picto('', 'fa-chart-bar', 'style="font-size: 1.5em; color: #667eea;"').' ';
print $langs->trans("Statistics");
print '</th>';
print '</tr>';

// Development Projects Statistics
print '<tr class="liste_titre" style="background: #667eea; color: white;">';
print '<td colspan="3"><strong>'.$langs->trans("DevelopmentProjects").'</strong></td>';
print '</tr>';

// Count projects by status
$sql = "SELECT status, COUNT(*) as nb FROM ".MAIN_DB_PREFIX."proddeviso_dev_project";
$sql .= " WHERE entity IN (".getEntity('proddeviso_dev_project').")";
$sql .= " GROUP BY status";
$resql = $db->query($sql);
$stats = array(0 => 0, 1 => 0, 2 => 0, 9 => 0);
$total_projects = 0;
if ($resql) {
	while ($obj = $db->fetch_object($resql)) {
		$stats[$obj->status] = $obj->nb;
		$total_projects += $obj->nb;
	}
	$db->free($resql);
}

print '<tr class="oddeven"><td width="50%">'.$langs->trans("DraftProjects").'</td>';
print '<td width="25%" class="right">'.$stats[0].'</td>';
print '<td width="25%" class="right"><span class="badge">'.$stats[0].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("ProjectsInProgress").'</td>';
print '<td class="right">'.$stats[1].'</td>';
print '<td class="right"><span class="badge badge-status4">'.$stats[1].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("CompletedProjects").'</td>';
print '<td class="right">'.$stats[2].'</td>';
print '<td class="right"><span class="badge badge-status6">'.$stats[2].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("CancelledProjects").'</td>';
print '<td class="right">'.$stats[9].'</td>';
print '<td class="right"><span class="badge badge-status9">'.$stats[9].'</span></td></tr>';
print '<tr class="liste_total"><td><strong>'.$langs->trans("Total").'</strong></td>';
print '<td class="right"><strong>'.$total_projects.'</strong></td>';
print '<td class="right"><strong><span class="badge" style="font-size: 1.1em;">'.$total_projects.'</span></strong></td></tr>';

// Change Requests Statistics
print '<tr class="liste_titre" style="background: #f5576c; color: white;">';
print '<td colspan="3"><strong>'.$langs->trans("ChangeRequests").'</strong></td>';
print '</tr>';

$sql = "SELECT status, COUNT(*) as nb FROM ".MAIN_DB_PREFIX."proddeviso_change_request";
$sql .= " WHERE entity IN (".getEntity('proddeviso').")";
$sql .= " GROUP BY status";
$resql = $db->query($sql);
$change_stats = array(0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 9 => 0);
$total_changes = 0;
if ($resql) {
	while ($obj = $db->fetch_object($resql)) {
		$change_stats[$obj->status] = $obj->nb;
		$total_changes += $obj->nb;
	}
	$db->free($resql);
}

print '<tr class="oddeven"><td>'.$langs->trans("Draft").'</td>';
print '<td class="right">'.$change_stats[0].'</td>';
print '<td class="right"><span class="badge">'.$change_stats[0].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("Submitted").'</td>';
print '<td class="right">'.$change_stats[1].'</td>';
print '<td class="right"><span class="badge badge-status1">'.$change_stats[1].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("UnderReview").'</td>';
print '<td class="right">'.$change_stats[2].'</td>';
print '<td class="right"><span class="badge badge-status4">'.$change_stats[2].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("Approved").'</td>';
print '<td class="right">'.$change_stats[3].'</td>';
print '<td class="right"><span class="badge badge-status6">'.$change_stats[3].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("Rejected").'</td>';
print '<td class="right">'.$change_stats[4].'</td>';
print '<td class="right"><span class="badge badge-status8">'.$change_stats[4].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("OnHold").'</td>';
print '<td class="right">'.$change_stats[5].'</td>';
print '<td class="right"><span class="badge badge-status7">'.$change_stats[5].'</span></td></tr>';
print '<tr class="oddeven"><td>'.$langs->trans("Implemented").'</td>';
print '<td class="right">'.$change_stats[9].'</td>';
print '<td class="right"><span class="badge badge-status6">'.$change_stats[9].'</span></td></tr>';
print '<tr class="liste_total"><td><strong>'.$langs->trans("Total").'</strong></td>';
print '<td class="right"><strong>'.$total_changes.'</strong></td>';
print '<td class="right"><strong><span class="badge" style="font-size: 1.1em;">'.$total_changes.'</span></strong></td></tr>';

print '</table>';
print '</div>';

// Recently Modified Projects
if ($user->hasRight('proddeviso', 'dev_project', 'read')) {
	$sql = "SELECT p.rowid, p.ref, p.label, p.status, p.date_modification";
	$sql .= " FROM ".MAIN_DB_PREFIX."proddeviso_dev_project as p";
	$sql .= " WHERE p.entity IN (".getEntity('proddeviso_dev_project').")";
	if ($socid) {
		$sql .= " AND p.fk_soc = ".((int) $socid);
	}
	$sql .= " ORDER BY p.date_modification DESC";
	$sql .= $db->plimit($max, 0);

	$resql = $db->query($sql);
	if ($resql) {
		$num = $db->num_rows($resql);
		
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th colspan="2">'.$langs->trans("RecentlyModifiedProjects", $max).'</th>';
		print '<th class="right">'.$langs->trans("DateModificationShort").'</th>';
		print '</tr>';

		if ($num > 0) {
			$i = 0;
			$projectstatic = new DevProject($db);
			while ($i < $num) {
				$obj = $db->fetch_object($resql);
				
				$projectstatic->id = $obj->rowid;
				$projectstatic->ref = $obj->ref;
				$projectstatic->label = $obj->label;
				$projectstatic->status = $obj->status;
				
				print '<tr class="oddeven">';
				print '<td class="nowrap">'.$projectstatic->getNomUrl(1).'</td>';
				print '<td>'.dol_escape_htmltag($obj->label).'</td>';
				print '<td class="right nowrap">'.dol_print_date($db->jdate($obj->date_modification), 'day').'</td>';
				print '</tr>';
				$i++;
			}
		} else {
			print '<tr class="oddeven"><td colspan="3" class="opacitymedium">'.$langs->trans("None").'</td></tr>';
		}
		print '</table><br>';
		$db->free($resql);
	}
}

// END MODULEBUILDER DRAFT DEVPROJECT */

print '</div></div>';

// End of page
llxFooter();
$db->close();
