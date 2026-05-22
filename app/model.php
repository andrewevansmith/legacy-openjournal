<?php

class Model extends Database
{
	function get_page_by_url($url)
	{
		$q = $this->query("SELECT * FROM page WHERE url='$url'");
		if (!$q)
		{
			$errorhandler = ErrorHandler::get_instance();
			$errorhandler->show_error("404", "This page cannot be found, sorry!");
		}
		return $q[0];
	}

	function get_site_information()
	{
		$q = $this->get('site');
		if (!$q)
		{
			$errorhandler = ErrorHandler::get_instance();
			$errorhandler->show_error("Config Error!", "Site configuration not set.");
		}
		return $q[0];
	}
}
