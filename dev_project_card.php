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

// Load Dolibarr environment
$res = 0;
if (!$res && file_exists("../../main.inc.php")) $res = @include "../../main.inc.php";
if (!$res) die("Include of main fails");

require_once DOL_DOCUMENT_ROOT.'/core/lib/functions2.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.form.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.formfile.class.php';
require_once DOL_DOCUMENT_ROOT.'/product/class/product.class.php';
require_once DOL_DOCUMENT_ROOT.'/user/class/user.class.php';
require_once __DIR__.'/class/dev_project.class.php';
require_once __DIR__.'/class/dev_phase.class.php';
require_once __DIR__.'/class/dev_task.class.php';
require_once __DIR__.'/lib/proddeviso.lib.php';

// Load translation files
$langs->loadLangs(array("proddeviso@proddeviso", "products", "other"));

// Get parameters
$id = GETPOST('id', 'int');
$ref = GETPOST('ref', 'alpha');
$action = GETPOST('action', 'aZ09');
$confirm = GETPOST('confirm', 'alpha');
$cancel = GETPOST('cancel', 'alpha');
$contextpage = GETPOST('contextpage', 'aZ') ? GETPOST('contextpage', 'aZ') : 'devprojectcard';
$backtopage = GETPOST('backtopage', 'alpha');
$active_tab = GETPOST('active_tab', 'int');

// Initialize technical objects
$object = new DevProject($db);
$phase = new DevPhase($db);
$extrafields = new ExtraFields($db);
$form = new Form($db);
$formfile = new FormFile($db);

// Fetch extrafields
$extrafields->fetch_name_optionals_label($object->table_element);

$hookmanager->initHooks(array('devprojectcard', 'globalcard'));

// Fetch object
if ($id > 0 || !empty($ref)) {
	$result = $object->fetch($id, $ref);
	if ($result < 0) {
		dol_print_error($db, $object->error);
		exit;
	}
}

// Security check
if (!$user->hasRight('proddeviso', 'proddeviso', 'read')) {
	accessforbidden();
}

/*
 * Actions
 */

$parameters = array();
$reshook = $hookmanager->executeHooks('doActions', $parameters, $object, $action);
if ($reshook < 0) setEventMessages($hookmanager->error, $hookmanager->errors, 'errors');

if (empty($reshook)) {
	$error = 0;

	// Cancel
	if ($cancel) {
		$urltogo = $backtopage ? $backtopage : dol_buildpath('/custom/proddeviso/dev_project_list.php', 1);
		header("Location: ".$urltogo);
		exit;
	}

	// Action create
	if ($action == 'add' && $user->hasRight('proddeviso', 'proddeviso', 'write')) {
		if (!$error) {
			$object->ref = GETPOST('ref', 'alpha') ? GETPOST('ref', 'alpha') : '';
			$object->label = GETPOST('label', 'alpha');
			$object->description = GETPOST('description', 'restricthtml');
			$object->fk_product = GETPOST('fk_product', 'int');
			$object->fk_user_responsible = GETPOST('fk_user_responsible', 'int');
			$object->fk_project = GETPOST('fk_project', 'int');
			$object->start_date = dol_mktime(0, 0, 0, GETPOST('start_datemonth', 'int'), GETPOST('start_dateday', 'int'), GETPOST('start_dateyear', 'int'));
			$object->target_completion_date = dol_mktime(0, 0, 0, GETPOST('target_completion_datemonth', 'int'), GETPOST('target_completion_dateday', 'int'), GETPOST('target_completion_dateyear', 'int'));
			$object->note_public = GETPOST('note_public', 'restricthtml');
			$object->note_private = GETPOST('note_private', 'restricthtml');
			$fk_template_set = GETPOST('fk_template_set', 'int');

			if (empty($object->label)) {
				setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("Label")), null, 'errors');
				$error++;
			}
			if (empty($object->fk_user_responsible)) {
				setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("ResponsibleUser")), null, 'errors');
				$error++;
			}
			if (empty($fk_template_set)) {
				setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("TaskTemplateSet")), null, 'errors');
				$error++;
			}

			if (!$error) {
				$db->begin();

				$id = $object->create($user);
				if ($id > 0) {
					// Create tasks from selected template
					$result = $object->createTasksFromTemplate($user, $fk_template_set);
					if ($result < 0) {
						$db->rollback();
						$error++;
						setEventMessages($object->error, $object->errors, 'errors');
						$action = 'create';
					}

					if (!$error) {
						$db->commit();
						setEventMessages($langs->trans("ProjectCreatedSuccessfully"), null, 'mesgs');
						$urltogo = $backtopage ? $backtopage : dol_buildpath('/custom/proddeviso/dev_project_card.php', 1).'?id='.$id;
						header("Location: ".$urltogo);
						exit;
					}
				} else {
					$db->rollback();
					$action = 'create';
					setEventMessages($object->error, $object->errors, 'errors');
				}
			} else {
				$action = 'create';
			}
		}
	}

	// Action update
	if ($action == 'update' && $user->hasRight('proddeviso', 'proddeviso', 'write')) {
		if (!$error) {
			$object->label = GETPOST('label', 'alpha');
			$object->description = GETPOST('description', 'restricthtml');
			$object->fk_product = GETPOST('fk_product', 'int');
			$object->fk_user_responsible = GETPOST('fk_user_responsible', 'int');
			$object->fk_project = GETPOST('fk_project', 'int');
			$object->start_date = dol_mktime(0, 0, 0, GETPOST('start_datemonth', 'int'), GETPOST('start_dateday', 'int'), GETPOST('start_dateyear', 'int'));
			$object->target_completion_date = dol_mktime(0, 0, 0, GETPOST('target_completion_datemonth', 'int'), GETPOST('target_completion_dateday', 'int'), GETPOST('target_completion_dateyear', 'int'));
			$object->note_public = GETPOST('note_public', 'restricthtml');
			$object->note_private = GETPOST('note_private', 'restricthtml');

			$result = $object->update($user);
			if ($result > 0) {
				$action = '';
				setEventMessages($langs->trans("RecordSaved"), null, 'mesgs');
			} else {
				$action = 'edit';
				setEventMessages($object->error, $object->errors, 'errors');
			}
		}
	}

	// Action to update one extrafield only
	if ($action == 'update_extras' && $user->hasRight('proddeviso', 'proddeviso', 'write')) {
		$object->fetch($id);
		$object->oldcopy = dol_clone($object, 2);
		
		$attribute = GETPOST('attribute', 'restricthtml');
		$value_posted = GETPOST('options_'.$attribute, 'none');
		
		// Get value from POST and set it
		$ret = $extrafields->setOptionalsFromPost(null, $object, $attribute);
		
		if ($ret < 0) {
			$error++;
			setEventMessages($extrafields->error, $extrafields->errors, 'errors');
			setEventMessages("DEBUG: setOptionalsFromPost failed with return: ".$ret, null, 'warnings');
		} else {
			setEventMessages("DEBUG: setOptionalsFromPost success. Attribute: ".$attribute.", Value from POST: ".$value_posted.", Value in object: ".$object->array_options['options_'.$attribute], null, 'warnings');
		}
		
		if (!$error) {
			$result = $object->updateExtraField($attribute, 'PRODDEVISO_MODIFY');
			
			if ($result < 0) {
				setEventMessages($object->error, $object->errors, 'errors');
				setEventMessages("DEBUG: updateExtraField failed with return: ".$result, null, 'warnings');
				$error++;
			} else {
				setEventMessages("DEBUG: updateExtraField success with return: ".$result, null, 'warnings');
			}
		}
		
		if (!$error) {
			$action = '';
			setEventMessages($langs->trans("RecordSaved"), null, 'mesgs');
			
			// Force reload to see changes
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			$action = 'edit_extras';
		}
	}

	// Action delete
	if ($action == 'confirm_delete' && $confirm == 'yes' && $user->hasRight('proddeviso', 'proddeviso', 'delete')) {
		$result = $object->delete($user);
		if ($result > 0) {
			setEventMessages($langs->trans("RecordDeleted"), null, 'mesgs');
			header("Location: ".dol_buildpath('/custom/proddeviso/dev_project_list.php', 1));
			exit;
		} else {
			$action = '';
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action clone
	if ($action == 'confirm_clone' && $confirm == 'yes' && $user->hasRight('proddeviso', 'proddeviso', 'write')) {
		$result = $object->createFromClone($user, $id);
		if ($result > 0) {
			setEventMessages($langs->trans("ObjectCloned"), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"].'?id='.$result);
			exit;
		} else {
			$action = '';
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action validate
	if ($action == 'confirm_validate' && $confirm == 'yes' && $user->hasRight('proddeviso', 'proddeviso', 'write')) {
		$result = $object->validate($user);
		if ($result > 0) {
			setEventMessages($langs->trans("RecordValidated"), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
			exit;
		} else {
			$action = '';
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action set to draft
	if ($action == 'confirm_setdraft' && $confirm == 'yes' && $user->hasRight('proddeviso', 'proddeviso', 'write')) {
		$result = $object->setDraft($user);
		if ($result > 0) {
			setEventMessages($langs->trans("StatusChanged"), null, 'mesgs');
			header("Location: ".$_SERVER["PHP_SELF"].'?id='.$object->id);
			exit;
		} else {
			$action = '';
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}
}

/*
 * View
 */

$title = $langs->trans("DevProject");
$help_url = '';

llxHeader('', $title, $help_url);

// Part to create
if ($action == 'create') {
	print load_fiche_titre($langs->trans("NewDevProject"), '', 'object_proddeviso@proddeviso');

	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="add">';
	print '<input type="hidden" name="backtopage" value="'.$backtopage.'">';

	print dol_get_fiche_head();

	print '<table class="border centpercent tableforfieldcreate">'."\n";

	// Ref (auto-generated)
	print '<tr><td class="titlefieldcreate">'.$langs->trans("Ref").'</td><td>';
	print '<em>'.$langs->trans("AutoGenerated").'</em>';
	print '</td></tr>';

	// Label
	print '<tr><td class="fieldrequired">'.$langs->trans("ProjectLabel").'</td><td>';
	print '<input class="flat minwidth300" type="text" name="label" value="'.dol_escape_htmltag(GETPOST('label', 'alpha')).'" autofocus>';
	print '</td></tr>';

	// Description
	print '<tr><td class="tdtop">'.$langs->trans("ProjectDescription").'</td><td>';
	print '<textarea class="flat" style="min-width: 750px;" name="description" rows="6">'.dol_escape_htmltag(GETPOST('description', 'restricthtml')).'</textarea>';
	print '</td></tr>';

	// Product (optional)
	print '<tr><td>'.$langs->trans("LinkedProduct").'</td><td>';
	print $form->select_produits(GETPOST('fk_product', 'int'), 'fk_product', '', 0, 0, -1, 2, '', 1, array(), 0, '1', 0, 'minwidth300');
	print '</td></tr>';

	// Responsible User
	print '<tr><td class="fieldrequired">'.$langs->trans("ResponsibleUser").'</td><td>';
	print $form->select_dolusers(GETPOST('fk_user_responsible', 'int') ? GETPOST('fk_user_responsible', 'int') : $user->id, 'fk_user_responsible', 1, '', 0, '', '', 0, 0, 0, '', 0, '', 'minwidth300');
	print '</td></tr>';

	// Linked Dolibarr Project (optional)
	print '<tr><td>'.$langs->trans("LinkedProject").'</td><td>';
	require_once DOL_DOCUMENT_ROOT.'/projet/class/project.class.php';
	require_once DOL_DOCUMENT_ROOT.'/core/class/html.formprojet.class.php';
	$formproject = new FormProjets($db);
	print $formproject->select_projects(-1, GETPOST('fk_project', 'int'), 'fk_project', 0, 0, 1, 1, 0, 0, 0, '', 1, 0, 'minwidth300');
	print '<br><span class="opacitymedium small">'.$langs->trans("LinkedProjectHelp").'</span>';
	print '</td></tr>';

	// Start Date
	print '<tr><td>'.$langs->trans("StartDate").'</td><td>';
	print $form->selectDate(dol_now(), 'start_date', 0, 0, 0, '', 1, 1);
	print '</td></tr>';

	// Target Completion Date
	print '<tr><td>'.$langs->trans("TargetCompletionDate").'</td><td>';
	print $form->selectDate(-1, 'target_completion_date', 0, 0, 1, '', 1, 1);
	print '</td></tr>';

	// Task Template Set
	print '<tr><td class="fieldrequired">'.$langs->trans("TaskTemplateSet").'</td><td>';
	// Get available template sets
	$sql = "SELECT rowid, template_name, description FROM ".MAIN_DB_PREFIX."proddeviso_dev_task_template_set";
	$sql .= " WHERE entity IN (".getEntity('proddeviso').")";
	$sql .= " ORDER BY template_name";
	$resql = $db->query($sql);
	if ($resql) {
		print '<select name="fk_template_set" class="flat minwidth300">';
		print '<option value="">-- '.$langs->trans("SelectATemplate").' --</option>';
		while ($obj = $db->fetch_object($resql)) {
			print '<option value="'.$obj->rowid.'"';
			if (GETPOST('fk_template_set', 'int') == $obj->rowid) print ' selected';
			print '>';
			print dol_escape_htmltag($obj->template_name);
			if ($obj->description) print ' - '.dol_trunc(dol_escape_htmltag($obj->description), 50);
			print '</option>';
		}
		print '</select>';
		$db->free($resql);
	} else {
		dol_print_error($db);
	}
	print '<br><span class="opacitymedium small">'.$langs->trans("TaskTemplateSetRequired").'</span>';
	print '</td></tr>';

	print '</table>';

	print dol_get_fiche_end();

	print $form->buttonsSaveCancel();

	print '</form>';
}

// Part to edit record
if (($id || $ref) && $action == 'edit') {
	print load_fiche_titre($langs->trans("EditDevProject"), '', 'object_proddeviso@proddeviso');

	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="update">';
	print '<input type="hidden" name="id" value="'.$object->id.'">';
	if ($backtopage) {
		print '<input type="hidden" name="backtopage" value="'.$backtopage.'">';
	}

	print dol_get_fiche_head();

	print '<table class="border centpercent tableforfieldcreate">'."\n";

	// Ref (read-only)
	print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans("Ref").'</td><td>';
	print $object->ref;
	print '</td></tr>';

	// Label
	print '<tr><td class="fieldrequired">'.$langs->trans("ProjectLabel").'</td><td>';
	print '<input type="text" name="label" class="flat minwidth300" value="'.dol_escape_htmltag($object->label).'" required>';
	print '</td></tr>';

	// Description
	print '<tr><td class="tdtop">'.$langs->trans("ProjectDescription").'</td><td>';
	print '<textarea name="description" class="flat minwidth300" rows="4">'.dol_escape_htmltag($object->description).'</textarea>';
	print '</td></tr>';

	// Product
	print '<tr><td>'.$langs->trans("LinkedProduct").'</td><td>';
	$form->select_produits($object->fk_product, 'fk_product', '', 0, 0, 1, 2, '', 0, array(), 0, '1', 0, 'minwidth300', 0, '', null, 1);
	print '</td></tr>';

	// Responsible User
	print '<tr><td class="fieldrequired">'.$langs->trans("ResponsibleUser").'</td><td>';
	print $form->select_dolusers($object->fk_user_responsible, 'fk_user_responsible', 1, '', 0, '', '', 0, 0, 0, '', 0, '', 'minwidth300');
	print '</td></tr>';

	// Linked Dolibarr Project
	print '<tr><td>'.$langs->trans("LinkedProject").'</td><td>';
	require_once DOL_DOCUMENT_ROOT.'/projet/class/project.class.php';
	require_once DOL_DOCUMENT_ROOT.'/core/class/html.formprojet.class.php';
	$formproject = new FormProjets($db);
	$formproject->select_projects(-1, $object->fk_project, 'fk_project', 0, 0, 1, 0, 0, 0, 0, '', 0, 0, 'minwidth300');
	print '</td></tr>';

	// Start Date
	print '<tr><td>'.$langs->trans("StartDate").'</td><td>';
	print $form->selectDate($object->start_date, 'start_date', 0, 0, 0, '', 1, 1);
	print '</td></tr>';

	// Target Completion Date
	print '<tr><td>'.$langs->trans("TargetCompletionDate").'</td><td>';
	print $form->selectDate($object->target_completion_date, 'target_completion_date', 0, 0, 0, '', 1, 1);
	print '</td></tr>';

	// Other attributes (extrafields)
	include DOL_DOCUMENT_ROOT.'/core/tpl/extrafields_edit.tpl.php';

	print '</table>';

	print dol_get_fiche_end();

	print $form->buttonsSaveCancel();

	print '</form>';
}

// Part to show record
if ($object->id > 0 && (empty($action) || ($action != 'edit' && $action != 'create'))) {
		print '<!-- DEBUG: View section started -->';
		$res = $object->fetch_optionals();
		print '<!-- DEBUG: fetch_optionals result: '.$res.' -->';
		
		$head = devproject_prepare_head($object);
		
		// Set next_prev_filter for navigation arrows
		$object->next_prev_filter = "entity = ".$conf->entity;
		
		// Additional ref info for navigation
		$morehtmlref = '<div class="refidno">';
		$morehtmlref .= 'ID: '.$object->id;
		$morehtmlref .= '</div>';

		dol_banner_tab($object, 'rowid', '', 1, 'rowid', 'rowid', $morehtmlref);

		print '<div class="fichecenter">';
		print '<div class="fichehalfleft">';
		print '<div class="underbanner clearboth"></div>';

		print '<table class="border centpercent tableforfield">'."\n";

		// Label
		print '<tr><td class="titlefield">'.$langs->trans("ProjectLabel").'</td><td>';
		print dol_escape_htmltag($object->label);
		print '</td></tr>';

		// Description
		if ($object->description) {
			print '<tr><td class="tdtop">'.$langs->trans("ProjectDescription").'</td><td>';
			print dol_nl2br($object->description);
			print '</td></tr>';
		}

		// Product
		if ($object->fk_product > 0) {
			print '<tr><td>'.$langs->trans("LinkedProduct").'</td><td>';
			$productstatic = new Product($db);
			$productstatic->fetch($object->fk_product);
			print $productstatic->getNomUrl(1);
			print '</td></tr>';
		}

		// Responsible User
		print '<tr><td>'.$langs->trans("ResponsibleUser").'</td><td>';
		$userstatic = new User($db);
		$userstatic->fetch($object->fk_user_responsible);
		print $userstatic->getNomUrl(1);
		print '</td></tr>';

		// Linked Dolibarr Project
		if ($object->fk_project > 0) {
			print '<tr><td>'.$langs->trans("LinkedProject").'</td><td>';
			require_once DOL_DOCUMENT_ROOT.'/projet/class/project.class.php';
			$projectstatic = new Project($db);
			$projectstatic->fetch($object->fk_project);
			print $projectstatic->getNomUrl(1);
			print '</td></tr>';
		}

		// Start Date
		if ($object->start_date) {
			print '<tr><td>'.$langs->trans("StartDate").'</td><td>';
			print dol_print_date($object->start_date, 'day');
			print '</td></tr>';
		}

		// Target Completion Date
		if ($object->target_completion_date) {
			print '<tr><td>'.$langs->trans("TargetCompletionDate").'</td><td>';
			print dol_print_date($object->target_completion_date, 'day');
			print '</td></tr>';
		}

		// Actual Completion Date
		if ($object->actual_completion_date) {
			print '<tr><td>'.$langs->trans("ActualCompletionDate").'</td><td>';
			print dol_print_date($object->actual_completion_date, 'day');
			print '</td></tr>';
		}

		// Status
		print '<tr><td>'.$langs->trans("Status").'</td><td>';
		print $object->getLibStatut(5);
		print '</td></tr>';

		print '</table>';

		print '</div>';
		print '<div class="fichehalfright">';

		// Phase Progress Overview
		print '<div class="underbanner clearboth"></div>';
		print '<table class="border centpercent tableforfield">';
		
		print '<tr><td colspan="2" class="titlefield"><strong>'.$langs->trans("PhaseProgress").'</strong></td></tr>';
		
		$phases = $phase->getPhasesByProject($object->id);
		if (count($phases) > 0) {
			foreach ($phases as $p) {
				print '<tr>';
				print '<td class="tdoverflowmax200" title="'.dol_escape_htmltag($p['name']).'">';
				print dol_escape_htmltag($p['name']);
				print '</td>';
				print '<td class="right">';
				
				// Progress bar
				$color = ($p['is_complete']) ? '#28a745' : ($p['percent'] > 0 ? '#ffc107' : '#ccc');
				print '<div style="width:100px; height:20px; border:1px solid #ddd; display:inline-block; vertical-align:middle; margin-right:5px;">';
				print '<div style="width:'.$p['percent'].'%; height:100%; background-color:'.$color.';"></div>';
				print '</div>';
				print '<span style="vertical-align:middle;">'.$p['percent'].'%</span>';
				print ' <span class="opacitymedium">('.$p['completed_tasks'].'/'.$p['total_tasks'].')</span>';
				print '</td>';
				print '</tr>';
			}
		} else {
			print '<tr><td colspan="2" class="opacitymedium">'.$langs->trans("NoTasksYet").'</td></tr>';
		}
		
		print '</table>';
		
		// Other attributes (extrafields)
		print '<div class="underbanner clearboth"></div>';
		print '<table class="border centpercent tableforfield">';
		
		// Debug: Show what data we have
		print '<!-- DEBUG Extrafields -->';
		print '<!-- Object ID: '.$object->id.' -->';
		print '<!-- Table Element: '.$object->table_element.' -->';
		print '<!-- Array Options: '.print_r($object->array_options, true).' -->';
		print '<!-- Extrafields attributes isset: '.(isset($extrafields->attributes[$object->table_element]['label']) ? 'YES' : 'NO').' -->';
		if (isset($extrafields->attributes[$object->table_element]['label'])) {
			print '<!-- Extrafields count: '.count($extrafields->attributes[$object->table_element]['label']).' -->';
		}
		print '<!-- END DEBUG -->';
		
		include DOL_DOCUMENT_ROOT.'/core/tpl/extrafields_view.tpl.php';
		print '</table>';

		print '</div>';
		print '</div>';

		print '<div class="clearboth"></div>';

		print dol_get_fiche_end();

		// Action buttons
		print '<div class="tabsAction">'."\n";

	// Validate
	if ($user->hasRight('proddeviso', 'proddeviso', 'write')) {
		if ($object->status == DevProject::STATUS_DRAFT) {
			print dolGetButtonAction($langs->trans('Validate'), '', 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=validate&token='.newToken(), '', $user->hasRight('proddeviso', 'proddeviso', 'write'));
		}
	}

	// Set to Draft
	if ($user->hasRight('proddeviso', 'proddeviso', 'write')) {
		if ($object->status == DevProject::STATUS_VALIDATED) {
			print dolGetButtonAction($langs->trans('SetToDraft'), '', 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=setdraft&token='.newToken(), '', $user->hasRight('proddeviso', 'proddeviso', 'write'));
		}
	}

	if ($user->hasRight('proddeviso', 'proddeviso', 'write')) {
		print '<a class="butAction" href="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'&action=edit">'.$langs->trans("Modify").'</a>'."\n";
		}

	if ($user->hasRight('proddeviso', 'proddeviso', 'write')) {
		print '<a class="butAction" href="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'&action=clone">'.$langs->trans("Clone").'</a>'."\n";
		}

	if ($user->hasRight('proddeviso', 'proddeviso', 'delete')) {
		print '<a class="butActionDelete" href="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'&action=delete">'.$langs->trans("Delete").'</a>'."\n";
		}

		print '</div>'."\n";

		// Confirmation dialogs
		if ($action == 'validate') {
			print $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('Validate'), $langs->trans('ConfirmValidateProject'), 'confirm_validate', '', 0, 1);
		}
		if ($action == 'setdraft') {
			print $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('SetToDraft'), $langs->trans('ConfirmSetToDraft'), 'confirm_setdraft', '', 0, 1);
		}

		// Phase Tabs with Tasks
		print '<div class="fichecenter">';
		print '<div class="underbanner clearboth"></div>';

		print load_fiche_titre($langs->trans("DevPhases"), '', '');

		// Get phases
		$phases = $phase->getPhasesByProject($object->id);
		
		if (count($phases) == 0) {
			print '<div class="info">'.$langs->trans("NoTasksYet").'</div>';
		} else {
			// Create tabs for each phase
			$head_phases = array();
			$h = 0;
			foreach ($phases as $p) {
				$is_phase_locked = !$object->isPhaseUnlocked($p['order']);
				$lock_icon = $is_phase_locked ? ' '.img_picto('', 'object_lock', 'class="paddingleft"') : '';
				$head_phases[$h][0] = $_SERVER["PHP_SELF"].'?id='.$object->id.'&active_tab='.$h;
				$head_phases[$h][1] = $p['name'].$lock_icon;
				$head_phases[$h][2] = 'phase_'.$p['id'];
				$h++;
			}

			if (empty($active_tab)) $active_tab = 0;

			print dol_get_fiche_head($head_phases, 'phase_'.$phases[$active_tab]['id'], '', -1, '');

			// Show tasks for active phase
			$current_phase = $phases[$active_tab];
			
			// Phase is locked?
			$is_locked = !$object->isPhaseUnlocked($current_phase['order']);
			
			if ($is_locked) {
				print '<div class="warning">';
				print img_warning().' '.$langs->trans("PhaseLocked");
				print '</div>';
			}

			// Get tasks for this phase
			$all_tasks = $object->getTasksByPhase();
			$tasks = isset($all_tasks[$current_phase['id']]) ? $all_tasks[$current_phase['id']] : array();
			
			// Debug: Show phase info
			if (getDolGlobalString('MAIN_SHOW_DEBUG_INFO')) {
				print '<div class="info">';
				print 'Current Phase ID: '.$current_phase['id'].'<br>';
				print 'Available Phase IDs in tasks: '.implode(', ', array_keys($all_tasks)).'<br>';
				print 'Tasks found: '.count($tasks);
				print '</div>';
			}

		// New Task button
		if ($user->hasRight('proddeviso', 'proddeviso', 'write') && !$is_locked) {
				print '<div class="right">';
				print '<a class="butAction" href="'.dol_buildpath('/custom/proddeviso/dev_task_card.php', 1).'?action=create&fk_project='.$object->id.'&fk_phase='.$current_phase['id'].'">';
				print $langs->trans("NewTask");
				print '</a>';
				print '</div>';
			}

			print '<div class="div-table-responsive-no-min">';
			print '<table class="tagtable liste">'."\n";
			
			print '<tr class="liste_titre">';
			print '<th>'.$langs->trans("TaskName").'</th>';
			print '<th>'.$langs->trans("AssignedUser").'</th>';
			print '<th class="center">'.$langs->trans("DueDate").'</th>';
			print '<th class="center">'.$langs->trans("Status").'</th>';
			print '<th class="center">'.$langs->trans("Progress").'</th>';
			print '<th class="center">'.$langs->trans("SignedBy").'</th>';
			print '<th></th>';
			print '</tr>'."\n";

			if (count($tasks) > 0) {
				foreach ($tasks as $task) {
					print '<tr class="oddeven">';
					
					// Task Name
					print '<td>';
					print '<a href="'.dol_buildpath('/custom/proddeviso/dev_task_card.php', 1).'?id='.$task->id.'">';
					print dol_escape_htmltag($task->task_name);
					print '</a>';
					print '</td>';
					
					// Assigned User
					print '<td>';
					if ($task->fk_user_assigned) {
						$userstatic = new User($db);
						$userstatic->fetch($task->fk_user_assigned);
						print $userstatic->getNomUrl(1);
					} elseif ($task->external_user_email) {
						print img_picto('External', 'email', 'class="paddingright"');
						print dol_escape_htmltag($task->external_user_name ? $task->external_user_name : $task->external_user_email);
					}
					print '</td>';
					
					// Due Date
					print '<td class="center">';
					if ($task->due_date) {
						print dol_print_date($task->due_date, 'day');
					}
					print '</td>';
					
					// Status
					print '<td class="center">';
					print $task->getLibStatut(5);
					print '</td>';
					
					// Progress
					print '<td class="center">';
					$progress = (int)$task->progress_percent;
					print '<div style="display:flex; align-items:center; justify-content:center;">';
					print '<div style="width:80px; height:16px; border:1px solid #ddd; border-radius:8px; overflow:hidden; margin-right:5px;">';
					$color = ($progress == 100) ? '#28a745' : (($progress > 0) ? '#ffc107' : '#e9ecef');
					print '<div style="background:'.$color.'; height:100%; width:'.$progress.'%;'.(($progress > 0) ? ' transition:width 0.3s;' : '').'></div>';
					print '</div>';
					print '<small>'.$progress.'%</small>';
					print '</div>';
					print '</td>';
					
					// Signed By
					print '<td class="center">';
					if ($task->fk_user_signature) {
						$userstatic = new User($db);
						$userstatic->fetch($task->fk_user_signature);
						print $userstatic->getNomUrl(-1);
						print '<br><span class="opacitymedium small">'.dol_print_date($task->signature_date, 'dayhour').'</span>';
					}
					print '</td>';
					
					// Actions
					print '<td class="right nowraponall">';
					print '</td>';
					
					print '</tr>'."\n";
				}
			} else {
				print '<tr><td colspan="7" class="opacitymedium center">'.$langs->trans("NoTasksYet").'</td></tr>';
			}

		print '</table>';
		print '</div>';

		print dol_get_fiche_end();
	}

	print '</div>';
}

// End of page
llxFooter();
$db->close();