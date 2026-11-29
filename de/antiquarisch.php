<!DOCTYPE html>
<html lang="de">
<?php
  // Die drei PHP-Seitem antiquarisch.php, archiv.php und besprechungen.php sind bis auf die Werte der ersten 5 Variablen identisch
  // Bei einer Veränderung des Seitendesigns können sie aus dem Template aux/templates/phptemplate.tpl neu generiert werden.
  $select = 'oldTitles';
  $thisDoc = 'antiquarisch';
  $claim = 'mike\'s antiquarische b&uuml;cher';
  $metaDesc = 'Mike\'s antiquarische B&uuml;cher';
  $keywords = 'Michael Gl&uuml;nz, Antiquariat, antiquarisch, B&uuml;cher, alte B&uuml;cher, second hand, used books';
  include("includes/archive_head.inc");
  $pageInfo = (isset($allTitles[$select][$titel])) ? $allTitles[$select][$titel][0].$allTitles[$select][$titel][1] : '';
  $titleInsert = (isset($allTitles[$select][$titel])) ? ': ' : '';
?>
<head>
	<title><?php echo $metaDesc.$titleInsert.$pageInfo ?></title>
	<meta charset="utf-8"/>
	<meta name="description" content="<?php echo $metaDesc.$titleInsert.$pageInfo ?>" />
	<meta name="keywords" content="<?php echo $keywords ?>" />
	<!-- Mobile viewport optimisation -->
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="css/complete.css" rel="stylesheet" type="text/css"/>
	<!--[if lte IE 7]>
	<link href="css/iehacks.css" rel="stylesheet" type="text/css" />
	<![endif]-->

	<!--[if lt IE 9]>
	<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
<!-- Dieser Teil unterscheidet sich von archiv.php und besprechungen.php  -->
<style>
  ul {list-style: none;}
  #main > .ym-column > .ym-col1 > ul > li {width:200px;height:180px;display:block;float:left;border:none}
  a.nocol:link, a.nocol:visited, a.nocol:hover, a.nocol:active {background:none !important}
</style>
<script src="/js/jquery.js"></script>
<script>
$(document).ready(function(){"use strict";$("li.active > a").attr("href","#"),$("#main > .ym-column > .ym-col1 > ul > li").each(function(){var a=$(this).find("a").attr("href"),b=a.match(/l=([a-z]+)$/);$(this).html("<div>"+$(this).html()+"</div>"),$(this).prepend('<a class="nocol" href="'+a+'"><img src="images/'+b[1]+'_120.jpg" /></a>')})});
</script>
<!-- Ende unterschiedlicher Quellcode -->
</head>
<body>
<ul class="ym-skiplinks">
	<li><a class="ym-skip" href="#nav">Skip to navigation (Press Enter)</a></li>
	<li><a class="ym-skip" href="#main">Skip to main content (Press Enter)</a></li>
</ul>

<div class="ym-wrapper">
	<div class="ym-wbox">
		<header>
			<h1><?php echo $claim ?></h1>
		</header>
		<nav id="nav">
			<div class="ym-hlist" >
				<ul>
<?php echo $breadcrumbs[$thisDoc] ?>
				  <li<?php echo $linkactive ?>><a href="<?php echo $thisDoc ?>.php"><?php echo $thisDoc ?></a></li>
				</ul>
			</div>
		</nav>
		<div id="main">
			<div class="ym-column linearize-level-1">
				<div class="ym-col1">
<?php include("includes/docselect.inc") ?>
				</div>
				<aside class="ym-col3">
					<div style="margin-left:20px">
<?php 
if (isset($titles[$titel][2])) {echo '<h3 style="margin-bottom:12px">'.$titles[$titel][2].'</h3>';};
if (isset($sideText) && $sideText != '') {echo $sideText;}
?>
					</div>
				</aside>
			</div>
		</div>
		<footer>
			<p>&copy; MG 2012 &ndash; Last update 2013-01-12 08:42:31 &ndash; Layout based on <a href="http://www.yaml.de">YAML</a></p>
		</footer>
	</div>
</div>

<!-- full skip link functionality in webkit browsers -->
<script src="js/yaml-focusfix.js"></script>
</body>
</html>
