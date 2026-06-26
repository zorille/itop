<?php
/**
 * Localized data
 *
 * @copyright   Copyright (C) 2013 XXXXX
 * @license     http://opensource.org/licenses/AGPL-3.0
 */
Dict::Add ( 'FR FR', 'French', 'Français', array (
		// Dictionary entries go here
		'Menu:Monitoring' => 'Supervision',
		'Monitoring:tab' => 'Supervision',
		'Server:options' => 'Options',
		'Class:BaseMonitoring' => 'Base de supervision',
		'Class:BaseMonitoring/Name' => '%1$s - %2$s',
		'Class:BaseMonitoring/Attribute:name' => 'Nom',
		'Class:BaseMonitoring/Attribute:name+' => 'Attention, le nom sert a retrouver le CI dans iTop pour le lier au ticket en cas d\'alerte',
		'Class:BaseMonitoring/Attribute:org_id' => 'Organisation',
		'Class:BaseMonitoring/Attribute:organization_uniq_id' => 'ID unique de l\'organisation',
		'Class:BaseMonitoring/Attribute:functionalci_id' => 'CI',
		'Class:BaseMonitoring/Attribute:functionalci_id+' => 'CI utilisant cette supervision',
		'Class:BaseMonitoring/Attribute:monitoring_id' => 'Id dans l\'outil de supervision',
		'Class:BaseMonitoring/Attribute:monitoring_id+' => 'Cross référence entre la supervision et la CMDB',
		'Class:BaseMonitoring/Attribute:monitoring_url' => 'URL de supervision',
		'Class:BaseMonitoring/Attribute:monitoring_url+' => 'URL du composant dans l\'outil de supervision',
		'Class:BaseMonitoring/Attribute:modele_id' => 'Modèle de supervision',
		'Class:BaseMonitoring/Attribute:modele_id+' => 'Modèle de service utilisé par cette supervision',
		
		'Class:MonitoringModele' => 'Modèle de supervision',
		'Class:MonitoringModele/Attribute:monitorings_list' => 'Liste de supervision',
		'Class:MonitoringModele/Attribute:monitorings_list+' => 'Supervision utilisant ce modèle',
		'Class:MonitoringModele/Attribute:controls_list' => 'Liste de contrôle',
		'Class:MonitoringModele/Attribute:controls_list+' => 'Contrôle utilisant ce modèle',
		'Class:MonitoringModele/Attribute:modeletype' => 'Type de Modèle',
		'Class:MonitoringModele/Attribute:modeletype/Value:equipment' => 'Equipement',
		'Class:MonitoringModele/Attribute:modeletype/Value:service' => 'Service',
		'Class:MonitoringModele/Attribute:modeletype/Value:controle' => 'Contrôle',
		
		'Class:FunctionalCI/Attribute:monitoring_list' => 'Liste de supervision',
		'Class:FunctionalCI/Attribute:monitoring_list+' => 'Supervisions appliquées au CI',
		'Class:FunctionalCI/Attribute:needmonitoring' => 'Supervisé ?',
		'Class:FunctionalCI/Attribute:needmonitoring+' => 'Ce CI doit\'il être supervisé ?',
		'Class:FunctionalCI/Attribute:needmonitoring/Value:yes' => 'Oui',
		'Class:FunctionalCI/Attribute:needmonitoring/Value:no' => 'Non',
		
		'CI:Overview:Monitoring' => 'Supervision',
		'CI:Overview:Monitoring:subtitle' => 'Liste des Supervision pour ce CI',
		'BaseMonitoring:baseinfo' => 'Informations générales',
		'BaseMonitoring:modele' => 'Modèle d\'equipement',
) );
?>
