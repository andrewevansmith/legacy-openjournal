<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="descripton" content="<?= $site['description'] ?>">
	<meta name="author" content="">
	<meta name="keywords" content="<?= $site['keywords'] ?>">
	<title><?= $site['name'] ?></title>
	<link rel="stylesheet" href="<?=BASE_URL?>themes/default/theme.css">
	<link rel="stylesheet" href="<?=BASE_URL?>app/jwysiwyg/jquery.wysiwyg.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.4/jquery.min.js"></script>
	<script type="text/javascript" src="<?=BASE_URL?>app/jwysiwyg/jquery.wysiwyg.js"></script>
	<script type="text/javascript" src="<?=BASE_URL?>app/jwysiwyg/controls/wysiwyg.image.js"></script>
	<script type="text/javascript" src="<?=BASE_URL?>app/jwysiwyg/controls/wysiwyg.link.js"></script>
	<script type="text/javascript" src="<?=BASE_URL?>app/jwysiwyg/controls/wysiwyg.table.js"></script>
	<script type="text/javascript">
		(function($) {
			$(document).ready(function() {
				$('#body').wysiwyg();
			});
		})(jQuery);
	</script>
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
			<div id="form">
				<h1>Add Page</h1>
				<?php $this->html->create_edit_form('page', $id, "edit_process/$id", Array('page_id','theme_id')); ?>
			</div>
		</article>
	</div>
	<footer>
		<?= $site['footer_info'] ?>
	</footer>
</div>

</body>
</html>
