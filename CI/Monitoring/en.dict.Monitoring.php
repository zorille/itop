<?php
/**
 * Localized data
 *
 * @copyright   Copyright (C) 2013 XXXXX
 * @license     http://opensource.org/licenses/AGPL-3.0
 */
Dict::Add ( 'EN US', 'English', 'English', array (
		// Dictionary entries go here
		'Menu:Monitoring' => 'Monitoring',
		'Monitoring:tab' => 'Monitoring',
		'Server:options' => 'Options',
		'Class:BaseMonitoring' => 'Monitoring Based',
		'Class:BaseMonitoring/Name' => '%1$s - %2$s',
		'Class:BaseMonitoring/Attribute:name' => 'Name',
		'Class:BaseMonitoring/Attribute:name+' => 'Warning, name is used to find iTop\'s CI to link it in the ticket in case of alart',
		'Class:BaseMonitoring/Attribute:org_id' => 'Organization',
		'Class:BaseMonitoring/Attribute:organization_uniq_id' => 'Organization Uniq ID',
		'Class:BaseMonitoring/Attribute:functionalci_id' => 'CI',
		'Class:BaseMonitoring/Attribute:functionalci_id+' => 'CI using this monitoring',
		'Class:BaseMonitoring/Attribute:monitoring_id' => 'Monitoring\'s id',
		'Class:BaseMonitoring/Attribute:monitoring_id+' => 'Cross reference between monitoring tools and CMDB',
		'Class:BaseMonitoring/Attribute:monitoring_url' => 'Monitoring URL',
		'Class:BaseMonitoring/Attribute:monitoring_url+' => 'URL of equipment in monitoring tool',
		'Class:BaseMonitoring/Attribute:modele_id' => 'Monitoring template',
		'Class:BaseMonitoring/Attribute:modele_id+' => 'Template used by monitoring tools',
		
		'Class:MonitoringModele' => 'Monitoring Template',
		'Class:MonitoringModele/Attribute:monitorings_list' => 'Monitoring list',
		'Class:MonitoringModele/Attribute:monitorings_list+' => 'Monitoring using this template',
		'Class:MonitoringModele/Attribute:controls_list' => 'Control list',
		'Class:MonitoringModele/Attribute:controls_list+' => 'Control using this template',
		'Class:MonitoringModele/Attribute:modeletype' => 'Template Type',
		'Class:MonitoringModele/Attribute:modeletype/Value:equipment' => 'Equipment',
		'Class:MonitoringModele/Attribute:modeletype/Value:service' => 'Service',
		'Class:MonitoringModele/Attribute:modeletype/Value:controle' => 'Control',

		'Class:FunctionalCI/Attribute:monitoring_list' => 'Monitoring list',
		'Class:FunctionalCI/Attribute:monitoring_list+' => 'Monitoring used by this CI',
		'Class:FunctionalCI/Attribute:needmonitoring' => 'Monitored ?',
		'Class:FunctionalCI/Attribute:needmonitoring+' => 'This CI must be Monitored ?',
		'Class:FunctionalCI/Attribute:needmonitoring/Value:yes' => 'Oui',
		'Class:FunctionalCI/Attribute:needmonitoring/Value:no' => 'Non',
		
		'CI:Overview:Monitoring' => 'Monitoring list',
		'CI:Overview:Monitoring:subtitle' => 'Monitoring used by this CI',
		'BaseMonitoring:baseinfo' => 'General information',
		'BaseMonitoring:modele' => 'Equipment Template',
) );
?>
