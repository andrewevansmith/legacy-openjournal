<!doctype HTML>
<html>
<head>
    <title><?=$title?> - Our CMS </title>
    <link rel="stylesheet" href="<?=BASE_URL?>css/style.css">
    <style>
    	#menu-item-1 a{ color: red;}
    </style>
</head>
<body>
	<h1><?=$title?></h1>

	<?=$body?>
	
	<ul>
		<li>Category ID: <?=$category_id?></li>
	</ul>

<?php include("footer.php"); ?> 

