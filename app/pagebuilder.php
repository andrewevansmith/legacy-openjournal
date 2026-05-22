<?php 

class PageBuilder extends Singleton 
{
	private $db;
	private $errorhandler;
	private $theme_name;
	private $data;

	function __construct()
	{
		$this->db = Database::get_instance();
		$this->errorhandler = ErrorHandler::get_instance();
		$this->get_theme();
		// $this->add_modules();
	}

	private function get_theme()
	{
		$theme = $this->db->query("SELECT theme_id FROM site");
		$theme = $theme[0];
		$theme = $theme['theme_id'];
		$theme_name = $this->db->query("SELECT url FROM theme WHERE theme_id='$theme'");
		$this->theme_name = $theme_name[0];
		$this->theme_name = $this->theme_name['url'];
	}

	public function get_module($location, $page)
	{
		$modules = $this->db->query("SELECT module_id FROM module_instance WHERE location_id='$location' AND page_id='$page'");
		if (count($modules) == 1) 
		{
			$module = $modules[0];
			$id = $module['module_id'];
			$urls = $this->db->query("SELECT url FROM module WHERE module_id='".$id."'");
			$url = $urls[0];
			$url1 = $url['url'];
			if (is_array($this->data)) extract($this->data);
			include MODULES_DIR . $url1 . '/template.php';
		} 
		elseif (count($modules) == 0)
		{
			return;
		}
		else
		{
			$this->errorhandler->show_error("Module error!", "Something went wrong loading a module.");
			return;
		}
	}

	public function build($data)
	{
		$this->data = $data;
		if (is_array($data)) extract($data);
		include THEMES_DIR . $this->theme_name . '/theme.php';
	}

}
