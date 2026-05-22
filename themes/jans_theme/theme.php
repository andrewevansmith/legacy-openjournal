<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="descripton" content="<?= $site['description'] ?>">
	<meta name="author" content="">
	<meta name="keywords" content="<?= $site['keywords'] ?>">
	<title><?= $title . ' - ' . $site['name'] ?></title>
	<link rel="stylesheet" href="<?=BASE_URL?>themes/default/theme.css">
</head>
<body>

<div id="wrapper">
	<header>
		<div id="logo">	
			<img src="<?=BASE_URL?>media/img/<?= $site['logo'] ?>" alt="<?= $site['name'] ?>">
		</div>
	</header>
	<div id="top_divider">
		<?php $this->get_module(1,$page_id); ?>
	</div>
	<div id="main">
		<div id="left_column">
		</div>
		<div id="right_column">
		</div>
		<div class="clear"></div>
		<article>
			<h1><?= $title ?></h1>
			<?= $body ?>
		</article>
	</div>
	<footer>
		<?= $site['footer_info'] ?>
		Hello world!
	</footer>
</div>

</body>
</html>
