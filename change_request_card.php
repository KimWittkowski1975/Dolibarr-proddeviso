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
 * \file       change_request_card.php
 * \ingroup    proddeviso
 * \brief      Card page for change requests (ISO 13485:7.3.9)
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
require_once __DIR__.'/class/change_request.class.php';
require_once __DIR__.'/class/change_review.class.php';
require_once __DIR__.'/lib/proddeviso.lib.php';

// Load translation files
$langs->loadLangs(array("proddeviso@proddeviso", "products", "other"));

// Get parameters
$id = GETPOST('id', 'int');
$ref = GETPOST('ref', 'alpha');
$action = GETPOST('action', 'aZ09');
$confirm = GETPOST('confirm', 'alpha');
$cancel = GETPOST('cancel', 'alpha');
$contextpage = GETPOST('contextpage', 'aZ') ? GETPOST('contextpage', 'aZ') : 'changerequestcard';
$backtopage = GETPOST('backtopage', 'alpha');

// Initialize technical objects
$object = new ChangeRequest($db);
$extrafields = new ExtraFields($db);
$form = new Form($db);
$formfile = new FormFile($db);

$hookmanager->initHooks(array('changerequestcard', 'globalcard'));

// Fetch object
if ($id > 0 || !empty($ref)) {
	$result = $object->fetch($id, $ref);
	if ($result < 0) {
		dol_print_error($db, $object->error);
		exit;
	}
}

// Security check
$permissiontoread = $user->hasRight('proddeviso', 'changerequest', 'read');
$permissiontoadd = $user->hasRight('proddeviso', 'changerequest', 'write');
$permissiontodelete = $user->hasRight('proddeviso', 'changerequest', 'delete');
$permissiontoreview = $user->hasRight('proddeviso', 'changerequest', 'review');
$permissiontoapprove = $user->hasRight('proddeviso', 'changerequest', 'approve');

if (!$permissiontoread) {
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
		$urltogo = $backtopage ? $backtopage : dol_buildpath('/custom/proddeviso/change_request_list.php', 1);
		header("Location: ".$urltogo);
		exit;
	}

	// Action create
	if ($action == 'add' && $permissiontoadd) {
		if (!$error) {
			$object->ref = GETPOST('ref', 'alpha') ? GETPOST('ref', 'alpha') : '';
			$object->title = GETPOST('title', 'alpha');
			$object->description = GETPOST('description', 'restricthtml');
			$object->justification = GETPOST('justification', 'restricthtml');
			$object->fk_product = GETPOST('fk_product', 'int');
			$object->fk_user_requester = $user->id; // Current user is requester
			$object->request_date = dol_now();
			$object->priority = GETPOST('priority', 'int');
			$object->category = GETPOST('category', 'alpha');
			$object->current_phase = 'Change Submission';
			$object->status = ChangeRequest::STATUS_DRAFT;

			if (empty($object->title)) {
				setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("Title")), null, 'errors');
				$error++;
			}
			if (empty($object->description)) {
				setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("Description")), null, 'errors');
				$error++;
			}
			if (empty($object->justification)) {
				setEventMessages($langs->trans("ErrorFieldRequired", $langs->transnoentitiesnoconv("Justification")), null, 'errors');
				$error++;
			}

			if (!$error) {
				$db->begin();
				$id = $object->create($user);
				if ($id > 0) {
					// Create phase instances
					$result = $object->createPhaseInstances();
					if ($result > 0) {
						// Create tasks from templates
						$result = $object->createTasksFromTemplate($user);
						if ($result >= 0) {
							$db->commit();
							setEventMessages($langs->trans("ChangeRequestCreated"), null, 'mesgs');
							$urltogo = dol_buildpath('/custom/proddeviso/change_request_card.php', 1).'?id='.$id;
							header("Location: ".$urltogo);
							exit;
						} else {
							$db->rollback();
							setEventMessages($object->error, $object->errors, 'errors');
							$action = 'create';
						}
					} else {
						$db->rollback();
						setEventMessages($object->error, $object->errors, 'errors');
						$action = 'create';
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
	if ($action == 'update' && $permissiontoadd) {
		if (!$error) {
			$object->title = GETPOST('title', 'alpha');
			$object->description = GETPOST('description', 'restricthtml');
			$object->justification = GETPOST('justification', 'restricthtml');
			$object->fk_product = GETPOST('fk_product', 'int');
			$object->priority = GETPOST('priority', 'int');
			$object->category = GETPOST('category', 'alpha');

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

	// Action delete
	if ($action == 'confirm_delete' && $confirm == 'yes' && $permissiontodelete) {
		$result = $object->delete($user);
		if ($result > 0) {
			setEventMessages($langs->trans("RecordDeleted"), null, 'mesgs');
			$urltogo = $backtopage ? $backtopage : dol_buildpath('/custom/proddeviso/change_request_list.php', 1);
			header("Location: ".$urltogo);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action submit
	if ($action == 'submit' && $permissiontoadd) {
		$result = $object->submit($user);
		if ($result > 0) {
			setEventMessages($langs->trans("ChangeRequestSubmitted"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action start initial review
	if ($action == 'start_initial_review' && $permissiontoreview) {
		$result = $object->startInitialReview($user);
		if ($result > 0) {
			setEventMessages($langs->trans("InitialReviewStarted"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action complete initial review
	if ($action == 'complete_initial_review' && $permissiontoreview) {
		$result = $object->completeInitialReview($user);
		if ($result > 0) {
			setEventMessages($langs->trans("InitialReviewCompleted"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action start impact assessment
	if ($action == 'start_impact_assessment' && $permissiontoreview) {
		$result = $object->startImpactAssessment($user);
		if ($result > 0) {
			setEventMessages($langs->trans("ImpactAssessmentStarted"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action add impact
	if ($action == 'add_impact' && $permissiontoreview) {
		$impact_area = GETPOST('impact_area', 'alpha');
		$risk_level = GETPOST('risk_level', 'int');
		$impact_description = GETPOST('impact_description', 'restricthtml');
		$mitigation = GETPOST('mitigation', 'restricthtml');

		if (empty($impact_area) || empty($risk_level) || empty($impact_description)) {
			setEventMessages($langs->trans("ErrorFieldRequired"), null, 'errors');
		} else {
			$result = $object->addImpact($impact_area, $risk_level, $impact_description, $mitigation);
			if ($result > 0) {
				setEventMessages($langs->trans("ImpactAdded"), null, 'mesgs');
				header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
				exit;
			} else {
				setEventMessages($object->error, $object->errors, 'errors');
			}
		}
	}

	// Action complete impact assessment
	if ($action == 'complete_impact_assessment' && $permissiontoreview) {
		$result = $object->completeImpactAssessment($user);
		if ($result > 0) {
			setEventMessages($langs->trans("ImpactAssessmentCompleted"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action start department reviews
	if ($action == 'start_department_reviews' && $permissiontoreview) {
		$departments = GETPOST('departments', 'array');
		
		if (empty($departments)) {
			setEventMessages($langs->trans("ErrorSelectAtLeastOneDepartment"), null, 'errors');
		} else {
			$result = $object->startDepartmentReviews($user);
			if ($result > 0) {
				// Create review records
				$result2 = $object->createReviews($departments);
				if ($result2 > 0) {
					setEventMessages($langs->trans("DepartmentReviewsStarted"), null, 'mesgs');
					header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
					exit;
				} else {
					setEventMessages($object->error, $object->errors, 'errors');
				}
			} else {
				setEventMessages($object->error, $object->errors, 'errors');
			}
		}
	}

	// Action approve review
	if ($action == 'approve_review' && $permissiontoreview) {
		$review_id = GETPOST('review_id', 'int');
		$comments = GETPOST('review_comments', 'restricthtml');
		
		$review = new ChangeReview($db);
		$result = $review->fetch($review_id);
		if ($result > 0) {
			$result = $review->approve($user, $comments);
			if ($result > 0) {
				setEventMessages($langs->trans("ReviewApproved"), null, 'mesgs');
				header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
				exit;
			} else {
				setEventMessages($review->error, $review->errors, 'errors');
			}
		}
	}

	// Action reject review
	if ($action == 'reject_review' && $permissiontoreview) {
		$review_id = GETPOST('review_id', 'int');
		$comments = GETPOST('review_comments', 'restricthtml');
		
		if (empty($comments)) {
			setEventMessages($langs->trans("RejectionReasonRequired"), null, 'errors');
		} else {
			$review = new ChangeReview($db);
			$result = $review->fetch($review_id);
			if ($result > 0) {
				$result = $review->reject($user, $comments);
				if ($result > 0) {
					setEventMessages($langs->trans("ReviewRejected"), null, 'mesgs');
					header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
					exit;
				} else {
					setEventMessages($review->error, $review->errors, 'errors');
				}
			}
		}
	}

	// Action complete department reviews
	if ($action == 'complete_department_reviews' && $permissiontoreview) {
		$result = $object->completeDepartmentReviews($user);
		if ($result > 0) {
			setEventMessages($langs->trans("DepartmentReviewsCompleted"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action start CCB decision
	if ($action == 'start_ccb_decision' && $permissiontoapprove) {
		$result = $object->startCCBDecision($user);
		if ($result > 0) {
			setEventMessages($langs->trans("CCBDecisionStarted"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action approve change
	if ($action == 'confirm_approve' && $confirm == 'yes' && $permissiontoapprove) {
		$justification = GETPOST('decision_justification', 'restricthtml');
		$result = $object->approve($user, $justification);
		if ($result > 0) {
			setEventMessages($langs->trans("ChangeRequestApproved"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action reject change
	if ($action == 'confirm_reject' && $confirm == 'yes' && $permissiontoapprove) {
		$justification = GETPOST('decision_justification', 'restricthtml');
		if (empty($justification)) {
			setEventMessages($langs->trans("RejectionReasonRequired"), null, 'errors');
		} else {
			$result = $object->reject($user, $justification);
			if ($result > 0) {
				setEventMessages($langs->trans("ChangeRequestRejected"), null, 'mesgs');
				header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
				exit;
			} else {
				setEventMessages($object->error, $object->errors, 'errors');
			}
		}
	}

	// Action put on hold
	if ($action == 'confirm_onhold' && $confirm == 'yes' && $permissiontoapprove) {
		$justification = GETPOST('decision_justification', 'restricthtml');
		$result = $object->putOnHold($user, $justification);
		if ($result > 0) {
			setEventMessages($langs->trans("ChangeRequestOnHold"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$object->id);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}

	// Action clone
	if ($action == 'confirm_clone' && $confirm == 'yes' && $permissiontoadd) {
		$result = $object->createFromClone($user, $object->id);
		if ($result > 0) {
			setEventMessages($langs->trans("ChangeRequestCloned"), null, 'mesgs');
			header("Location: ".$_SERVER['PHP_SELF'].'?id='.$result);
			exit;
		} else {
			setEventMessages($object->error, $object->errors, 'errors');
		}
	}
}

/*
 * View
 */

$title = $langs->trans("ChangeRequest");
$help_url = '';
llxHeader('', $title, $help_url);

// Part to create
if ($action == 'create') {
	print load_fiche_titre($langs->trans("NewChangeRequest"), '', 'object_proddeviso@proddeviso');

	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="add">';
	if ($backtopage) {
		print '<input type="hidden" name="backtopage" value="'.$backtopage.'">';
	}

	print dol_get_fiche_head();

	print '<table class="border centpercent tableforfieldcreate">'."\n";

	// Title
	print '<tr><td class="titlefieldcreate fieldrequired">'.$langs->trans("Title").'</td><td>';
	print '<input class="flat minwidth500" type="text" name="title" value="'.GETPOST('title', 'alpha').'" autofocus="autofocus">';
	print '</td></tr>'."\n";

	// Description
	print '<tr><td class="fieldrequired">'.$langs->trans("Description").'</td><td>';
	require_once DOL_DOCUMENT_ROOT.'/core/class/doleditor.class.php';
	$doleditor = new DolEditor('description', GETPOST('description', 'restricthtml'), '', 200, 'dolibarr_notes', '', false, true, getDolGlobalString('FCKEDITOR_ENABLE_SOCIETE'), ROWS_5, '90%');
	$doleditor->Create();
	print '</td></tr>'."\n";

	// Justification
	print '<tr><td class="fieldrequired">'.$langs->trans("Justification").'</td><td>';
	$doleditor = new DolEditor('justification', GETPOST('justification', 'restricthtml'), '', 150, 'dolibarr_notes', '', false, true, getDolGlobalString('FCKEDITOR_ENABLE_SOCIETE'), ROWS_4, '90%');
	$doleditor->Create();
	print '</td></tr>'."\n";

	// Product
	print '<tr><td>'.$langs->trans("Product").'</td><td>';
	$form->select_produits(GETPOST('fk_product', 'int'), 'fk_product', '', 0, 0, -1, 2, '', 0, array(), 0, '1', 0, 'minwidth300', 1);
	print '</td></tr>'."\n";

	// Priority
	print '<tr><td>'.$langs->trans("Priority").'</td><td>';
	$priorities = array(1 => $langs->trans('Low'), 2 => $langs->trans('Medium'), 3 => $langs->trans('High'), 4 => $langs->trans('Critical'));
	print $form->selectarray('priority', $priorities, GETPOST('priority', 'int') ? GETPOST('priority', 'int') : 2, 0, 0, 0, '', 0, 0, 0, '', 'minwidth200');
	print '</td></tr>'."\n";

	// Category
	print '<tr><td>'.$langs->trans("Category").'</td><td>';
	$categories = array(
		'Design' => $langs->trans('Design'),
		'Process' => $langs->trans('Process'),
		'Documentation' => $langs->trans('Documentation'),
		'Software' => $langs->trans('Software'),
		'Hardware' => $langs->trans('Hardware'),
		'Other' => $langs->trans('Other')
	);
	print $form->selectarray('category', $categories, GETPOST('category', 'alpha'), 1, 0, 0, '', 0, 0, 0, '', 'minwidth200');
	print '</td></tr>'."\n";

	print '</table>'."\n";

	print dol_get_fiche_end();

	print $form->buttonsSaveCancel("Create");

	print '</form>';
}

// Part to edit
if (($id || $ref) && $action == 'edit' && $permissiontoadd) {
	print load_fiche_titre($langs->trans("EditChangeRequest"), '', 'object_proddeviso@proddeviso');

	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="update">';
	print '<input type="hidden" name="id" value="'.$object->id.'">';

	print dol_get_fiche_head();

	print '<table class="border centpercent">'."\n";

	// Ref (readonly)
	print '<tr><td class="titlefieldcreate">'.$langs->trans("Ref").'</td><td>';
	print $object->ref;
	print '</td></tr>'."\n";

	// Title
	print '<tr><td class="fieldrequired">'.$langs->trans("Title").'</td><td>';
	print '<input class="flat minwidth500" type="text" name="title" value="'.$object->title.'">';
	print '</td></tr>'."\n";

	// Description
	print '<tr><td class="fieldrequired">'.$langs->trans("Description").'</td><td>';
	require_once DOL_DOCUMENT_ROOT.'/core/class/doleditor.class.php';
	$doleditor = new DolEditor('description', $object->description, '', 200, 'dolibarr_notes', '', false, true, getDolGlobalString('FCKEDITOR_ENABLE_SOCIETE'), ROWS_5, '90%');
	$doleditor->Create();
	print '</td></tr>'."\n";

	// Justification
	print '<tr><td class="fieldrequired">'.$langs->trans("Justification").'</td><td>';
	$doleditor = new DolEditor('justification', $object->justification, '', 150, 'dolibarr_notes', '', false, true, getDolGlobalString('FCKEDITOR_ENABLE_SOCIETE'), ROWS_4, '90%');
	$doleditor->Create();
	print '</td></tr>'."\n";

	// Product
	print '<tr><td>'.$langs->trans("Product").'</td><td>';
	$form->select_produits($object->fk_product, 'fk_product', '', 0, 0, -1, 2, '', 0, array(), 0, '1', 0, 'minwidth300', 1);
	print '</td></tr>'."\n";

	// Priority
	print '<tr><td>'.$langs->trans("Priority").'</td><td>';
	$priorities = array(1 => $langs->trans('Low'), 2 => $langs->trans('Medium'), 3 => $langs->trans('High'), 4 => $langs->trans('Critical'));
	print $form->selectarray('priority', $priorities, $object->priority, 0, 0, 0, '', 0, 0, 0, '', 'minwidth200');
	print '</td></tr>'."\n";

	// Category
	print '<tr><td>'.$langs->trans("Category").'</td><td>';
	$categories = array(
		'Design' => $langs->trans('Design'),
		'Process' => $langs->trans('Process'),
		'Documentation' => $langs->trans('Documentation'),
		'Software' => $langs->trans('Software'),
		'Hardware' => $langs->trans('Hardware'),
		'Other' => $langs->trans('Other')
	);
	print $form->selectarray('category', $categories, $object->category, 0, 0, 0, '', 0, 0, 0, '', 'minwidth200');
	print '</td></tr>'."\n";

	print '</table>'."\n";

	print dol_get_fiche_end();

	print $form->buttonsSaveCancel();

	print '</form>';
}

// Part to show record
if ($object->id > 0 && (empty($action) || ($action != 'edit' && $action != 'create'))) {
	$head = array();
	$h = 0;

	$head[$h][0] = dol_buildpath('/proddeviso/change_request_card.php', 1).'?id='.$object->id;
	$head[$h][1] = $langs->trans("ChangeRequest");
	$head[$h][2] = 'card';
	$h++;

	print dol_get_fiche_head($head, 'card', $langs->trans("ChangeRequest"), -1, 'object_proddeviso@proddeviso');

	$formconfirm = '';

	// Confirmation to delete
	if ($action == 'delete') {
		$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('DeleteChangeRequest'), $langs->trans('ConfirmDeleteObject'), 'confirm_delete', '', 0, 1);
	}

	// Confirmation to clone
	if ($action == 'clone') {
		$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('CloneChangeRequest'), $langs->trans('ConfirmCloneChangeRequest'), 'confirm_clone', '', 0, 1);
	}

	// Confirmation to approve
	if ($action == 'approve') {
		$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('ApproveChangeRequest'), $langs->trans('ConfirmApproveChangeRequest'), 'confirm_approve', array(array('type' => 'text', 'name' => 'decision_justification', 'label' => $langs->trans('Justification'), 'value' => '', 'morecss' => 'minwidth500')), 0, 1);
	}

	// Confirmation to reject
	if ($action == 'reject') {
		$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('RejectChangeRequest'), $langs->trans('ConfirmRejectChangeRequest'), 'confirm_reject', array(array('type' => 'text', 'name' => 'decision_justification', 'label' => $langs->trans('Justification'), 'value' => '', 'morecss' => 'minwidth500')), 0, 1);
	}

	// Confirmation to put on hold
	if ($action == 'onhold') {
		$formconfirm = $form->formconfirm($_SERVER["PHP_SELF"].'?id='.$object->id, $langs->trans('PutChangeRequestOnHold'), $langs->trans('ConfirmPutOnHold'), 'confirm_onhold', array(array('type' => 'text', 'name' => 'decision_justification', 'label' => $langs->trans('Justification'), 'value' => '', 'morecss' => 'minwidth500')), 0, 1);
	}

	// Call Hook formConfirm
	$parameters = array('formConfirm' => $formconfirm, 'lineid' => 0);
	$reshook = $hookmanager->executeHooks('formConfirm', $parameters, $object, $action);
	if (empty($reshook)) {
		$formconfirm .= $hookmanager->resPrint;
	} elseif ($reshook > 0) {
		$formconfirm = $hookmanager->resPrint;
	}

	// Print form confirm
	print $formconfirm;

	// Object card
	// ------------------------------------------------------------
	$linkback = '<a href="'.dol_buildpath('/proddeviso/change_request_list.php', 1).'">'.$langs->trans("BackToList").'</a>';

	$morehtmlref = '<div class="refidno">';
	// Title
	$morehtmlref .= $object->title;
	$morehtmlref .= '</div>';

	dol_banner_tab($object, 'ref', $linkback, 1, 'ref', 'ref', $morehtmlref);

	print '<div class="fichecenter">';
	print '<div class="fichehalfleft">';
	print '<div class="underbanner clearboth"></div>';
	print '<table class="border centpercent tableforfield">'."\n";

	// Description
	print '<tr><td class="titlefield">'.$langs->trans("Description").'</td><td>';
	print dol_htmlentitiesbr($object->description);
	print '</td></tr>'."\n";

	// Justification
	print '<tr><td>'.$langs->trans("Justification").'</td><td>';
	print dol_htmlentitiesbr($object->justification);
	print '</td></tr>'."\n";

	// Product
	if ($object->fk_product > 0) {
		print '<tr><td>'.$langs->trans("Product").'</td><td>';
		$productstatic = new Product($db);
		$productstatic->fetch($object->fk_product);
		print $productstatic->getNomUrl(1);
		print '</td></tr>'."\n";
	}

	// Requester
	print '<tr><td>'.$langs->trans("Requester").'</td><td>';
	$userstatic = new User($db);
	$userstatic->fetch($object->fk_user_requester);
	print $userstatic->getNomUrl(-1);
	print '</td></tr>'."\n";

	// Request date
	print '<tr><td>'.$langs->trans("RequestDate").'</td><td>';
	print dol_print_date($object->request_date, 'day');
	print '</td></tr>'."\n";

	print '</table>';
	print '</div>';

	print '<div class="fichehalfright">';
	print '<div class="underbanner clearboth"></div>';
	print '<table class="border centpercent tableforfield">'."\n";

	// Priority
	print '<tr><td class="titlefield">'.$langs->trans("Priority").'</td><td>';
	$priorities = array(1 => $langs->trans('Low'), 2 => $langs->trans('Medium'), 3 => $langs->trans('High'), 4 => $langs->trans('Critical'));
	print $priorities[$object->priority];
	print '</td></tr>'."\n";

	// Category
	print '<tr><td>'.$langs->trans("Category").'</td><td>';
	print $object->category;
	print '</td></tr>'."\n";

	// Current phase
	print '<tr><td>'.$langs->trans("CurrentPhase").'</td><td>';
	print $object->current_phase;
	print '</td></tr>'."\n";

	// Status
	print '<tr><td>'.$langs->trans("Status").'</td><td>';
	print $object->getLibStatut(4);
	print '</td></tr>'."\n";

	// Decision (if any)
	if (!empty($object->decision)) {
		print '<tr><td>'.$langs->trans("Decision").'</td><td>';
		print $object->decision;
		print '</td></tr>'."\n";

		if (!empty($object->decision_date)) {
			print '<tr><td>'.$langs->trans("DecisionDate").'</td><td>';
			print dol_print_date($object->decision_date, 'day');
			print '</td></tr>'."\n";
		}

		if (!empty($object->decision_justification)) {
			print '<tr><td>'.$langs->trans("DecisionJustification").'</td><td>';
			print dol_htmlentitiesbr($object->decision_justification);
			print '</td></tr>'."\n";
		}
	}

	print '</table>';
	print '</div>';
	print '</div>';

	print '<div class="clearboth"></div>';

	print dol_get_fiche_end();

	// Buttons for actions
	print '<div class="tabsAction">'."\n";
	$parameters = array();
	$reshook = $hookmanager->executeHooks('addMoreActionsButtons', $parameters, $object, $action);
	if ($reshook < 0) {
		setEventMessages($hookmanager->error, $hookmanager->errors, 'errors');
	}

	if (empty($reshook)) {
		// Edit
		if ($object->status == ChangeRequest::STATUS_DRAFT && $permissiontoadd) {
			print dolGetButtonAction('', $langs->trans('Modify'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=edit&token='.newToken(), '', $permissiontoadd);
		}

		// Submit
		if ($object->status == ChangeRequest::STATUS_DRAFT && $permissiontoadd) {
			print dolGetButtonAction('', $langs->trans('Submit'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=submit&token='.newToken(), '', $permissiontoadd);
		}

		// Start Initial Review
		if ($object->status == ChangeRequest::STATUS_SUBMITTED && $object->current_phase == 'Change Submission' && $permissiontoreview) {
			print dolGetButtonAction('', $langs->trans('StartInitialReview'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=start_initial_review&token='.newToken(), '', $permissiontoreview);
		}

		// Complete Initial Review
		if ($object->current_phase == 'Initial Review' && $permissiontoreview) {
			print dolGetButtonAction('', $langs->trans('CompleteInitialReview'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=complete_initial_review&token='.newToken(), '', $permissiontoreview);
		}

		// Start Impact Assessment
		if ($object->current_phase == 'Initial Review' && $permissiontoreview) {
			print dolGetButtonAction('', $langs->trans('StartImpactAssessment'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=start_impact_assessment&token='.newToken(), '', $permissiontoreview);
		}

		// Complete Impact Assessment
		if ($object->current_phase == 'Impact Assessment' && $permissiontoreview) {
			print dolGetButtonAction('', $langs->trans('CompleteImpactAssessment'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=complete_impact_assessment&token='.newToken(), '', $permissiontoreview);
		}

		// Complete Department Reviews
		if ($object->current_phase == 'Department Reviews' && $permissiontoreview) {
			if ($object->areAllReviewsComplete()) {
				print dolGetButtonAction('', $langs->trans('CompleteDepartmentReviews'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=complete_department_reviews&token='.newToken(), '', $permissiontoreview);
			}
		}

		// Start CCB Decision
		if ($object->current_phase == 'Department Reviews' && $permissiontoapprove) {
			print dolGetButtonAction('', $langs->trans('StartCCBDecision'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=start_ccb_decision&token='.newToken(), '', $permissiontoapprove);
		}

		// CCB Actions (Approve/Reject/On Hold)
		if ($object->current_phase == 'CCB Decision' && $permissiontoapprove) {
			print dolGetButtonAction('', $langs->trans('Approve'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=approve&token='.newToken(), '', $permissiontoapprove);
			print dolGetButtonAction('', $langs->trans('Reject'), 'danger', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=reject&token='.newToken(), '', $permissiontoapprove);
			print dolGetButtonAction('', $langs->trans('PutOnHold'), 'default', $_SERVER["PHP_SELF"].'?id='.$object->id.'&action=onhold&token='.newToken(), '', $permissiontoapprove);
		}

		// Clone
		if ($permissiontoadd) {
			print dolGetButtonAction('', $langs->trans('ToClone'), 'default', $_SERVER['PHP_SELF'].'?id='.$object->id.'&action=clone&token='.newToken(), '', $permissiontoadd);
		}

		// Delete
		if ($permissiontodelete) {
			print dolGetButtonAction('', $langs->trans('Delete'), 'delete', $_SERVER['PHP_SELF'].'?id='.$object->id.'&action=delete&token='.newToken(), '', $permissiontodelete);
		}
	}
	print '</div>'."\n";

	// Phase workflow visualization
	print '<div class="div-table-responsive-no-min">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th>'.$langs->trans("Phase").'</th>';
	print '<th>'.$langs->trans("Status").'</th>';
	print '<th>'.$langs->trans("StartDate").'</th>';
	print '<th>'.$langs->trans("CompletedDate").'</th>';
	print '<th>'.$langs->trans("Comments").'</th>';
	print '</tr>';

	$phases = $object->getPhases();
	foreach ($phases as $phase) {
		print '<tr class="oddeven">';
		print '<td>';
		if ($phase->phase_name == $object->current_phase) {
			print '<strong>'.$phase->phase_name.'</strong>';
		} else {
			print $phase->phase_name;
		}
		print '</td>';
		print '<td>';
		$status_label = array(0 => 'Pending', 1 => 'In Progress', 2 => 'Completed');
		print $status_label[$phase->status];
		print '</td>';
		print '<td>'.($phase->start_date ? dol_print_date($phase->start_date, 'day') : '-').'</td>';
		print '<td>'.($phase->completed_date ? dol_print_date($phase->completed_date, 'day') : '-').'</td>';
		print '<td>'.dol_htmlentitiesbr($phase->comments).'</td>';
		print '</tr>';
	}
	print '</table>';
	print '</div>';

	// Department Reviews Section (only show if in relevant phases)
	if (in_array($object->current_phase, array('Department Reviews', 'CCB Decision', 'Implementation', 'Verification', 'Change Closure'))) {
		print '<br>';
		print '<div class="div-table-responsive-no-min">';
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th>'.$langs->trans("Department").'</th>';
		print '<th>'.$langs->trans("Reviewer").'</th>';
		print '<th>'.$langs->trans("Status").'</th>';
		print '<th>'.$langs->trans("Comments").'</th>';
		print '<th>'.$langs->trans("ReviewDate").'</th>';
		if ($object->current_phase == 'Department Reviews' && $permissiontoreview) {
			print '<th>'.$langs->trans("Actions").'</th>';
		}
		print '</tr>';

		$reviews = $object->getReviews();
		if (count($reviews) > 0) {
			foreach ($reviews as $review) {
				print '<tr class="oddeven">';
				print '<td>'.$review->department_name.'</td>';
				print '<td>'.$review->getReviewerName().'</td>';
				print '<td>'.$review->getLibStatut(5).'</td>';
				print '<td>'.dol_htmlentitiesbr($review->comments).'</td>';
				print '<td>'.($review->review_date ? dol_print_date($review->review_date, 'day') : '-').'</td>';
				
				if ($object->current_phase == 'Department Reviews' && $permissiontoreview && $review->review_status == ChangeReview::STATUS_PENDING) {
					print '<td>';
					print '<a class="butAction" href="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'&action=approve_review&review_id='.$review->id.'&token='.newToken().'">'.$langs->trans("Approve").'</a> ';
					print '<a class="butAction" href="'.$_SERVER["PHP_SELF"].'?id='.$object->id.'&action=reject_review&review_id='.$review->id.'&token='.newToken().'">'.$langs->trans("Reject").'</a>';
					print '</td>';
				} elseif ($object->current_phase == 'Department Reviews' && $permissiontoreview) {
					print '<td>-</td>';
				}
				print '</tr>';
			}
		} else {
			$colspan = ($object->current_phase == 'Department Reviews' && $permissiontoreview) ? 6 : 5;
			print '<tr><td colspan="'.$colspan.'"><span class="opacitymedium">'.$langs->trans("NoReviews").'</span></td></tr>';
		}
		print '</table>';
		print '</div>';

		// Add review form (if no reviews exist yet and in correct phase)
		if (count($reviews) == 0 && $object->current_phase == 'Impact Assessment' && $permissiontoreview) {
			print '<br>';
			print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
			print '<input type="hidden" name="token" value="'.newToken().'">';
			print '<input type="hidden" name="action" value="start_department_reviews">';
			print '<input type="hidden" name="id" value="'.$object->id.'">';
			
			print '<div class="titre">'.$langs->trans("SelectDepartmentsForReview").'</div>';
			
			$departments = array('R&D', 'Production', 'Quality Assurance', 'Regulatory Affairs', 'Service', 'Sales', 'Marketing');
			foreach ($departments as $dept) {
				print '<input type="checkbox" name="departments[]" value="'.$dept.'"> '.$dept.'<br>';
			}
			
			print '<br>';
			print '<input type="submit" class="button" value="'.$langs->trans("StartDepartmentReviews").'">';
			print '</form>';
		}
	}

	// Impact Analysis Section
	if (in_array($object->current_phase, array('Impact Assessment', 'Department Reviews', 'CCB Decision', 'Implementation', 'Verification', 'Change Closure'))) {
		print '<br>';
		print load_fiche_titre($langs->trans("ImpactAnalysis"), '', '');
		
		print '<div class="div-table-responsive-no-min">';
		print '<table class="noborder centpercent">';
		print '<tr class="liste_titre">';
		print '<th>'.$langs->trans("ImpactArea").'</th>';
		print '<th>'.$langs->trans("RiskLevel").'</th>';
		print '<th>'.$langs->trans("Description").'</th>';
		print '<th>'.$langs->trans("Mitigation").'</th>';
		print '</tr>';

		$impacts = $object->getImpacts();
		if (count($impacts) > 0) {
			foreach ($impacts as $impact) {
				print '<tr class="oddeven">';
				print '<td>'.$impact->impact_area.'</td>';
				print '<td>';
				$risk_levels = array(1 => 'Low', 2 => 'Medium', 3 => 'High');
				print $risk_levels[$impact->risk_level];
				print '</td>';
				print '<td>'.dol_htmlentitiesbr($impact->description).'</td>';
				print '<td>'.dol_htmlentitiesbr($impact->mitigation).'</td>';
				print '</tr>';
			}
		} else {
			print '<tr><td colspan="4"><span class="opacitymedium">'.$langs->trans("NoImpacts").'</span></td></tr>';
		}
		print '</table>';
		print '</div>';

		// Add impact form (if in Impact Assessment phase)
		if ($object->current_phase == 'Impact Assessment' && $permissiontoreview) {
			print '<br>';
			print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'">';
			print '<input type="hidden" name="token" value="'.newToken().'">';
			print '<input type="hidden" name="action" value="add_impact">';
			print '<input type="hidden" name="id" value="'.$object->id.'">';
			
			print '<table class="border centpercent">';
			
			print '<tr><td class="fieldrequired">'.$langs->trans("ImpactArea").'</td><td>';
			print '<input type="text" name="impact_area" class="flat minwidth300" value="">';
			print '</td></tr>';
			
			print '<tr><td class="fieldrequired">'.$langs->trans("RiskLevel").'</td><td>';
			$risk_levels = array(1 => 'Low', 2 => 'Medium', 3 => 'High');
			print $form->selectarray('risk_level', $risk_levels, '', 0);
			print '</td></tr>';
			
			print '<tr><td class="fieldrequired">'.$langs->trans("Description").'</td><td>';
			print '<textarea name="impact_description" class="flat minwidth500" rows="3"></textarea>';
			print '</td></tr>';
			
			print '<tr><td>'.$langs->trans("Mitigation").'</td><td>';
			print '<textarea name="mitigation" class="flat minwidth500" rows="3"></textarea>';
			print '</td></tr>';
			
			print '</table>';
			
			print '<br>';
			print '<input type="submit" class="button" value="'.$langs->trans("AddImpact").'">';
			print '</form>';
		}
	}

	// Implementation Notes (if in Implementation phase)
	if ($object->current_phase == 'Implementation' && $permissiontoadd) {
		print '<br>';
		print load_fiche_titre($langs->trans("ImplementationNotes"), '', '');
		print '<div>';
		print dol_htmlentitiesbr($object->implementation_notes);
		print '</div>';
	}

	// Verification Notes (if in Verification phase)
	if ($object->current_phase == 'Verification' && $permissiontoreview) {
		print '<br>';
		print load_fiche_titre($langs->trans("VerificationNotes"), '', '');
		print '<div>';
		print dol_htmlentitiesbr($object->verification_notes);
		print '</div>';
	}
}

// End of page
llxFooter();
$db->close();
