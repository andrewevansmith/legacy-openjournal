<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="descripton" content="<?= $site['description'] ?>">
	<meta name="author" content="">
	<meta name="keywords" content="<?= $site['keywords'] ?>">
	<title><?= $site['name'] ?></title>
	<link rel="stylesheet" href="<?=BASE_URL?>themes/<?=$theme_name?>/theme.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.4/jquery.min.js"></script>
</head>
<body>

<div id="wrapper">
	<header>
		<div id="logo">	
			<img src="<?=BASE_URL?>media/img/<?= $site['logo'] ?>" alt="<?= $site['name'] ?>">
		</div>
	</header>
	<div id="top_divider">
	</div>
	<div id="main">
		<div class="clear"></div>
		<article>
			<h1>Themes</h1>
			<ul>
				<?php foreach ($themes as $theme): ?>
				<li>
					<a href="<?=BASE_URL?>change_theme/<?=$theme['theme_id']?>"><?=$theme['title']?></a>
					<?php if ($site['theme_id'] == $theme['theme_id']) echo "(current)"; ?>
				</li>
				<?php endforeach; ?>
			</ul>
			<a href="<?=BASE_URL?>update_themes"><button>Update</button></a>
		</article>
	</div>
	<footer>
		<?= $site['footer_info'] ?>
	</footer>
</div>

</body>
</html>
