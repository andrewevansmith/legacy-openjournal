<style>
	#topnav { margin: 0; padding: 0; }
	nav>#topnav>li {
		float: left;
		padding: 5px 15px;
		list-style: none;
		margin-top: 10px;
	}
	#topnav a { color: #333; font-style: italic; text-decoration: none; }
	#topnav a:hover { color: #111; }
	#topnav>li:hover {
		background: #eee; outline: 1px solid #ccc; 
	}
	.clear { clear: both; }
</style>
<nav>
	<ul id="topnav">
		<?php foreach ($pages as $page): ?>
			<li><a href="<?=BASE_URL.'page/'.$page['url']?>"><?=$page['title']?></a></li>
		<?php endforeach; ?>
	</ul>
	<div class="clear"></div>
</nav>
