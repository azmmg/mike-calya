<!DOCTYPE html>
<html lang="de">
<?php
  // Die drei PHP-Seitem antiquarisch.php, archiv.php und besprechungen.php sind bis auf die Werte der ersten 5 Variablen identisch
  // Bei einer Veränderung des Seitendesigns können sie aus dem Template aux/templates/phptemplate.tpl neu generiert werden.
  $select = 'rezTitles';
  $thisDoc = 'besprechungen';
  $claim = 'mike\'s buchbesprechungen';
  $metaDesc = 'Mike\'s Buchbesprechungen';
  $keywords = 'Michael Gl&uuml;nz, Buchbesprechungen, Rezensionen, B&uuml;cher, Romane';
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
	<style>
	  .textPrev {font-size:90%;margin-left:8px;margin-bottom:6px;}
	  blockquote { /* The blockquote styling ist taken from http://www.1stwebdesigner.com/css/css-tricks-quotes-tooltips/ */
	  padding-top: 16px;
	  overflow: hidden; /* clearfix alternative */
	  font-size: 18px;
	  line-height: 150%;
	  color: #454545;
	  width:85%;
	  }
	  blockquote:before {
	  display: block;
	  float: left;
	  margin: 20px 12px 0 0;
	  font-size: 100px; /* let's make it a big quote! */
	  content: open-quote; /* here we define our :before as a smart quote. It could be any content, even the HTML entity alternative to this opening quote, that is “ */
	  color: #bababa;
	  text-shadow: 0 1px 1px #909090;
	  }
	  blockquote:after {
	  content: none;
	  /* could be content:close-quote; but lets keep it clean*/
	  }
	  .entrefilet {line-height:1.2em}
	  .cite {font-size:small;padding-right:100px;text-align:right;margin-top:4px}
	  div.ym-col1 > h4 {color:#555;padding-left:20px;font-size:11pt}
	</style>
	<script src="/js/jquery.js"></script>
	<script>
	  $(document).ready(function(){
	    "use strict";
	    $('#main > .ym-column > .ym-col1 > ul > li > a').each(function () {
	        var myNode = $(this).parent();
	        var myMatch = $(this).attr("href").match(/l=([A-Za-z0-9_]+)$/);//alert(myMatch);
	        $.getJSON("fetch_file.php?",{"incfile":'bespr_'+myMatch[1]+'.inc'},function(data){
                   var myText = (data.htmlfrag.length > 400) ? data.htmlfrag.substr(0,400)+'...' : data.htmlfrag;
	           var myHref = myNode.find('a').attr('href');
	           myNode.html('<div>' + myNode.html() + '</div>');
	           myNode.append('<div class="textPrev">'+myText+'</div>');
                });
            });
	})
	</script>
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
