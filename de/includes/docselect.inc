<?php
// Fall 0 : Menu anzeigen
if (!isset($titel) or $titel == '') {
       echo "<h3>Auswahl</h3>\n<ul>\n";
       foreach ($titles as $sigle => $titleinfo) {
         echo '<li><a href="'.$thisDoc.'.php?titel='.$sigle.'">'.$titleinfo[0]."</a> $titleinfo[1] ($titleinfo[3])</li>\n";
       };
       echo "</ul>\n";
} else {
// Fall 1 : Titel suchen und Text anzeigen
   if (isset($titles[$titel])) {
   // Haupttext
      $incfile1 = 'includes/'.$prefixes[$thisDoc][0].$titel.'.inc'; // echo $incfile1;
      if (file_exists ($incfile1)) {
           $fh=fopen($incfile1,'r');
           $mainText=fread($fh, filesize($incfile1));
           fclose($fh);
      } else {
           $mainText='Der Text konnte nicht gefunden werden';
      }
   // Nebentext
      $incfile2 = 'includes/'.$prefixes[$thisDoc][1].$titel.'.inc'; // echo $incfile2;
      if (file_exists ($incfile2)) {
           $fh=fopen($incfile2,'r');
           $sideText=fread($fh, filesize($incfile2));
           fclose($fh);
      } else {
           $sideText='Der Text konnte nicht gefunden werden';
      }
   } else {
        $mainText='Der Titel existiert nicht';
   } 
echo $mainText;
}
?>
