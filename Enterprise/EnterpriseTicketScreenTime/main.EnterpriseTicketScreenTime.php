<?php

class TicketScreenTimeBackofficeExtension implements iBackofficeLinkedScriptsExtension, iBackofficeLinkedStylesheetsExtension, iBackofficeReadyScriptExtension
{
	public function GetLinkedScriptsAbsUrls(): array
	{
		return array(utils::GetAbsoluteUrlModulesRoot().'EnterpriseTicketScreenTime/assets/js/EnterpriseTicketScreenTime.js');
	}

	public function GetLinkedStylesheetsAbsUrls(): array
	{
		return array(utils::GetAbsoluteUrlModulesRoot().'EnterpriseTicketScreenTime/assets/css/EnterpriseTicketScreenTime.css');
	}

	public function GetReadyScript(): string
	{
		$iHeartbeat = (int)MetaModel::GetModuleSetting('EnterpriseTicketScreenTime', 'heartbeat_seconds', 15);
		$iIdleTimeout = (int)MetaModel::GetModuleSetting('EnterpriseTicketScreenTime', 'idle_timeout_seconds', 300);
		$sEndpoint = utils::GetAbsoluteUrlModulesRoot().'EnterpriseTicketScreenTime/ajax/EnterpriseTicketScreenTime.ajax.php';

		$aTicketClasses = array('Ticket');
		if (class_exists('MetaModel') && method_exists('MetaModel', 'EnumChildClasses')) {
			foreach (MetaModel::EnumChildClasses('Ticket', ENUM_CHILD_CLASSES_ALL) as $sTicketClass) {
				$aTicketClasses[] = $sTicketClass;
			}
		}
		$aTicketClasses = array_values(array_unique($aTicketClasses));

		return "window.TicketScreenTimeConfig = { endpoint: ".json_encode($sEndpoint).", heartbeatSeconds: $iHeartbeat, idleTimeoutSeconds: $iIdleTimeout, ticketClasses: ".json_encode($aTicketClasses)." }; if (window.TicketScreenTime) { window.TicketScreenTime.init(window.TicketScreenTimeConfig); }";
	}
}
