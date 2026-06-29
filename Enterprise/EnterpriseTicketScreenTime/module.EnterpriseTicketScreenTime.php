<?php
// Copyright (C) 2026
// iTop module: EnterpriseTicketScreenTime

SetupWebPage::AddModule(
	__FILE__,
	'EnterpriseTicketScreenTime/1.0.1',
	array(
		'label' => 'Ticket screen time tracker',
		'category' => 'business',
		'dependencies' => array(
			'itop-config-mgmt/2.0.0',
			'itop-tickets/3.2.0',
		),
		'mandatory' => false,
		'visible' => true,
		'datamodel' => array(
			'main.EnterpriseTicketScreenTime.php',
		),
		'webservice' => array(),
		'data.struct' => array(),
		'data.sample' => array(),
		'doc.manual_setup' => '',
		'doc.more_information' => '',
		'settings' => array(
			'heartbeat_seconds' => '15',
			'idle_timeout_seconds' => '300',
		),
	)
);
