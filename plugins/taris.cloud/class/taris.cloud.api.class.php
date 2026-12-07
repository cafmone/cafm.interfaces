<?php
/**
 * taris_cloud_api
 *
 * @package phppublisher
 * @author Alexander Kuballa
 * @copyright Copyright (c) 2008 - 2026, Alexander Kuballa
 * @license GNU GENERAL PUBLIC LICENSE Version 2 (see ../LICENSE.TXT)
 * @version 1.0
 */
require_once(CLASSDIR.'lib/interfaces/interfaces.api.class.php');

class taris_cloud_api extends interfaces_api
{
	//--------------------------------------------
	/**
	 * Constructor
	 *
	 * @access public
	 * @param file $file
	 * @param htmlobject_response $response
	 * @param query $db
	 * @param user $user
	 */
	//--------------------------------------------

	function __construct( $file, $response, $db, $user ) {
		$this->response = $response;
		$this->user = $user;
		$this->db = $db;
		$this->file = $file;
		$this->settings = PROFILESDIR.'taris.cloud.ini';
		$this->ini = $this->file->get_ini($this->settings);
		$this->plugin = 'taris.cloud';
		$this->modules = array('facilities','rooms','backup','upload');

		#### TODO controller
		#require_once(CLASSDIR.'plugins/taris.cloud/class/taris.cloud.controller.class.php');
		#$this->controller = new taris_cloud_controller($this->file, $this->response, $this->db, $this->user);

		#$this->response->html->help($this->controller);

	}

}
?>
