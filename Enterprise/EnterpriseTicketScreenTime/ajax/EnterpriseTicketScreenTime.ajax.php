<?php
//require_once('../../approot.inc.php');
if (!defined('APPROOT')) require_once(__DIR__.'/../../../approot.inc.php');
require_once(APPROOT.'application/application.inc.php');
require_once(APPROOT.'application/startup.inc.php');

LoginWebPage::DoLogin();

header('Content-Type: application/json; charset=UTF-8');

try {
	$sOperation = utils::ReadParam('operation', '', false, 'raw_data');
	$sClass = utils::ReadParam('class', '', false, 'class');
	$iTicketId = (int)utils::ReadParam('id', 0, false, 'integer');
	$iDelta = (int)utils::ReadParam('delta', 0, false, 'integer');

	if (($sOperation !== 'heartbeat') || ($iTicketId <= 0) || ($sClass === '')) {
		throw new Exception('Invalid parameters');
	}
	if (!MetaModel::IsValidClass($sClass) || (($sClass !== 'Ticket') && !is_subclass_of($sClass, 'Ticket'))) {
		return;
	}
	if ($iDelta <= 0 || $iDelta > 3600) {
		throw new Exception('Invalid delta');
	}

	$oTicket = MetaModel::GetObject($sClass, $iTicketId, false);
	if (!$oTicket) {
		throw new Exception('Ticket not found');
	}

	$oUser = UserRights::GetUserObject();
	$iUserId = (int)$oUser->GetKey();

	$oSearch = DBObjectSearch::FromOQL('SELECT TicketScreenTime WHERE ticket_id = :ticket_id AND user_id = :user_id');
	$oSet = new DBObjectSet($oSearch, array(), array('ticket_id' => $iTicketId, 'user_id' => $iUserId));
	$oEntry = $oSet->Fetch();

	if ($oEntry) {
		$oEntry->Set('seconds', ((int)$oEntry->Get('seconds')) + $iDelta);
		$oEntry->Set('last_update', date('Y-m-d H:i:s'));
		$oEntry->DBUpdate();
	} else {
		$oEntry = MetaModel::NewObject('TicketScreenTime');
		$oEntry->Set('ticket_id', $iTicketId);
		$oEntry->Set('user_id', $iUserId);
		$oEntry->Set('seconds', $iDelta);
		$oEntry->Set('last_update', date('Y-m-d H:i:s'));
		$oEntry->DBInsert();
	}

	echo json_encode(array('status' => 'ok', 'seconds' => (int)$oEntry->Get('seconds')));
} catch (Exception $e) {
	http_response_code(400);
	echo json_encode(array('status' => 'error', 'message' => $e->getMessage()));
}
