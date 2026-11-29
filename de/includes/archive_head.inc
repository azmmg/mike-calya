<?php
$prefixes = array (
   'antiquarisch' => array('antiquarisch_','leseprobe_'),
   'archiv' => array('','rightcol_'),
   'besprechungen' => array('bespr_','leseprobe_')
);
$allTitles = array (
   'arcTitles' => array (
      'bericht_ernen'   => array('Schreibseminar Ernen 2004','','','2004'),
      'ESC2004'         => array('European Song Contest','','','2004'),
      'nachruf_derrida' => array('Nachruf Jacques Derrida','','','2004'),
      'reisebericht_istanbul1998'  => array('Istanbul 1998',' - Ein Reisebericht','','1998'),
      'reisebericht_istanbul2005'  => array('Istanbul 2005',' - Ein Reisebericht','','2005'),
      ),
   'rezTitles' => array (
      'tartt'      => array('Der kleine Freund',' von Donna Tartt','Leseprobe','2004'),
      'aliasgrace' => array('Alias Grace',' von Margaret Atwood','Leseprobe','2002'),
      'chambre'    => array('La chambre des r&ecirc;ves',' von Ferit Karaormanli','Intertext','2002'),
      'obsession'  => array('Obsession',' - Ein erotischer Roman von Glen Duncan','Leseprobe','2002'),
      'orgmasch'   => array('Orgasmusmaschine',' - Erotische Erz&auml;hlungen von Annette Berr','Leseprobe','2001'),
      'wolfhall'   => array('Wolf Hall',' - Roman von Hilary Mantel','Abbildung','2009')
   ),
   'oldTitles' => array (
      'granger'    => array('Contes de l\'ombre et de la lumi&egrave;re',' von Ernest Granger','Textprobe','1922'),
      'jphebel'    => array('Alemannische Gedichte',' von Johann Peter Hebel','Textprobe','1900'),
      'istrehber'  => array('&#304;stanbul &#350;ehri Rehberi','','Textprobe','1934')
   )
);
// $select wird vom aufrufenden Dokument vorgegeben und hat als Inhalt einen der Keys der ersten Ebene von $allTitles
$titles = $allTitles[$select];
if (isset ($_GET['titel'])) {$titel = $_GET['titel'];$linkactive='';} else {$titel = '';$linkactive=' class="active"';};
$mainText='';
$sidetext='';

$breadcrumbs = array (
   'antiquarisch' =>	"\t\t\t\t  <li><a href=\"index.html\">index &gt;</a></li>\n\t\t\t\t  <li><a href=\"buecher.html\">b&uuml;cher &gt;</a></li>\n",
   'archiv' =>	"\t\t\t\t  <li><a href=\"index.html\">index &gt;</a></li>\n",
   'besprechungen' =>	"\t\t\t\t  <li><a href=\"index.html\">index &gt;</a></li>\n\t\t\t\t  <li><a href=\"buecher.html\">b&uuml;cher &gt;</a></li>\n"
);
?>