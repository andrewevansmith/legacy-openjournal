<?php

class HTMLHelper extends Singleton
{    
    /**
     * Outputs an edit form based on a database table for insertion purposes.
	 * autofilling input fields with existing information
     *
     * @param  string $table Database table to create edit a row
	 * @param  integer $id The id of the row that you wis hto edit
     * @param  string $action Controller method to post results to 
     * @param  array $exclusions Optional - Used to remove fields that you don't want 
     * @return void
     */

    function create_edit_form($table, $id, $action, $exclusions=NULL)
    {
        $db = new Database();
        $fields = $db->query("SHOW COLUMNS FROM $table");  
        $data = $db->query("SELECT * FROM $table WHERE ". $table.'_id'."='$id'");
		if (!$data) 
		{
			$errorhandler = ErrorHandler::get_instance();
			$errorhandler->show_error('','Cound not create edit form!');
		}
		$data = $data[0];
        // Remove exclusions
        $count = 0;
        foreach ($fields as &$field)
        {
            if (in_array($field['Field'], $exclusions))
                unset($fields[$count]);
            $count++;
        }
        echo '<form action="' . BASE_URL . $action . '" method="post">'; 
        foreach ($fields as &$field)
        {
            // Remove parentheses
            $type = explode('(', $field['Type']);
			switch ($type[0])
			{
				case 'varchar':
					echo '<label for="'.$field['Field'].'">'. ucwords($field['Field']) .'</label>';
					echo '<input id="'.$field['Field'].'" type="text" name="'. $field['Field'] .'" 
					value="'.$data[$field['Field']].'">';
					break;
				case 'text':
					echo '<label for="'.$field['Field'].'">'. ucwords($field['Field']) .'</label>';
					echo '<textarea id="'.$field['Field'].'" name="'. $field['Field'] .'">'.$data[$field['Field']].'</textarea>';
					break;
				case 'int':
					echo '<label for="'.$field['Field'].'">'. ucwords($field['Field']) .'</label>';
					echo '<input id="'.$field['Field'].'" type="text" name="'. $field['Field'] .'"
					value="'.$data[$field['Field']].'">';
					break;
				default:
					echo '<label for="'.$field['Field'].'">'. ucwords($field['Field']) .'</label>';
					echo '<input id="'.$field['Field'].'" type="text" name="'. $field['Field'] .'" 
					value="'.$data[$field['Field']].'">';
					break;
	       	} }
        echo '<input type="submit" value="Submit">';
        echo '</form>';
    }

    /**
     * Outputs a form based on a database table for insertion purposes.
     *
     * @param  string $table Database table to create insert form
     * @param  string $action Controller method to post results to 
     * @param  array $exclusions Optional - Used to remove fields that you don't want 
     * @return void
     */

    function create_insert_form($table, $action, $exclusions=NULL)
    {
        $db = new Database();
        $fields = $db->query("SHOW COLUMNS FROM $table");  
		
        // Remove exclusions
        $count = 0;
        foreach ($fields as &$field)
        {
            if (in_array($field['Field'], $exclusions))
                unset($fields[$count]);
            $count++;
        }
        echo '<form action="' . BASE_URL . $action . '" method="post">'; 
        foreach ($fields as &$field)
        {
            // Remove parentheses
            $type = explode('(', $field['Type']);
			switch ($type[0])
			{
				case 'varchar':
					echo '<label for="'.$field['Field'].'">'. ucwords($field['Field']) .'</label>';
					echo '<input id="'.$field['Field'].'" type="text" name="'. $field['Field'] .'">';
					break;
				case 'text':
					echo '<label for="'.$field['Field'].'">'. ucwords($field['Field']) .'</label>';
					echo '<textarea id="'.$field['Field'].'" name="'. $field['Field'] .'"></textarea>';
					break;
				case 'int':
					echo '<label for="'.$field['Field'].'">'. ucwords($field['Field']) .'</label>';
					echo '<input id="'.$field['Field'].'" type="text" name="'. $field['Field'] .'">';
					break;
				default:
					echo '<label for="'.$field['Field'].'">'. ucwords($field['Field']) .'</label>';
					echo '<input id="'.$field['Field'].'" type="text" name="'. $field['Field'] .'">';
					break;
	       	}
        }
        echo '<input type="submit" value="Submit">';
        echo '</form>';
    }

    function create_table($data, $headings=true)
    {
        echo "<table>";
        if ($headings)
        {
            echo '<tr>';
            foreach (array_keys($data[0]) as $field) 
            {
                echo "<th>" . str_replace('_', ' ', ucwords($field)) . "</th>";
            }
            echo "</tr>";
        }
        foreach ($data as $entry)
        {
            echo "<tr>";
            foreach ($entry as $value) echo "<td>" . $value . "</td>"; 
            echo "</tr>";
        }
        echo "</table>";
    }

    function create_list($data, $field, $type)
    {
        echo ($type == 'ul') ? "<ul>" : "<ol>";
        foreach ($data as $row) echo "<li>" . $row[$field] . "</li>";
        echo ($type == 'ul') ? "<ul>" : "<ol>";
    }

}
