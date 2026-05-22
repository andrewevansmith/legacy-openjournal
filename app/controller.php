<?php

class Controller extends Singleton 
{
    public $model;
    public $html;
    public $page_builder;

    function __construct()
    {
        $this->model = Model::get_instance();
        $this->html = HTMLHelper::get_instance();
        $this->page_builder = PageBuilder::get_instance();
    }

    function index()
    {
		$this->page('home');
    }

	function page($url)
	{
		$data = $this->model->get_page_by_url($url);
		foreach ($data as &$input)
		{
			$input = html_entity_decode($input);
			$input = stripslashes($input);
		}
		$data['pages'] = $this->model->get('page');
		$data['site'] = $this->model->get_site_information();
		$this->page_builder->build($data);
	}

	function add_page()
	{
		$categories = $this->model->get('category');
		$site = $this->model->get_site_information();
		include 'views/add_page.php';			
	}

	function edit_page($id)
	{
		$categories = $this->model->get('category');
		$site = $this->model->get_site_information();
		include 'views/edit_page.php';			
	}

	function process()
	{
		foreach ($_POST as &$input)
		{
			$input = htmlentities($input);
			$input = mysql_real_escape_string($input);
		}
		$this->model->insert('page', $_POST);
		redirect('index');
	}

	function edit_process($id)
	{
		$this->model->update('page', $id, $_POST);
		redirect('index');
	}

	
	function list_themes()
	{
		$themes = $this->model->get('theme');
		$theme_id = $this->model->get_column('site', 'theme_id', 'name', 'openjournal');
		$theme_name = $this->model->get_column('theme', 'url', 'theme_id', $theme_id);
		$site = $this->model->get_one('site', 'name', 'openjournal');
		include 'views/themes.php';			
	}


	function change_theme($id)
	{
		$q = $this->model->query("UPDATE site SET theme_id='$id'");
		if (!$q)
		{
			$errorhandler = ErrorHandler::get_instance();
			$errorhandler->show_error("Could not update theme!", "");
		}
		redirect('list_themes');
	}

  
	function update_themes()
	{
		$themes = directory_map(THEMES_DIR);
		foreach (array_keys($themes) as $theme_dir)
		{
			$config = Array();
			$locations = Array();
			include THEMES_DIR . $theme_dir . '/config.php';
			if (!$this->model->row_exists('theme',"title='".$config['title']."'"))
			{
				$this->model->insert('theme', $config);	
				$id = $this->model->get_last_id();
				foreach ($locations as $location)
				{
					$loc = Array(
						'name' => $location,
						'theme_id' => $id
					);
					$this->model->insert('theme_location', $loc);
				}
			}
		}
		redirect('list_themes');
	}

	function update_modules()
	{
		$modules = directory_map(MODULES_DIR);
		foreach (array_keys($modules) as $module_dir)
		{
			$settings = Array();
			include MODULES_DIR . $module_dir . '/settings.php';
			if (!$this->model->row_exists('module',"title='".$settings['title']."'"))
			{
				$this->model->insert('module', $settings);	
			}
		}
		redirect('list_modules');
	}

}
