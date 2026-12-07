<?php
function tt(int $x){ return $x; }
$o = new stdClass;
echo "#1 "; try { @tt($u); } catch (TypeError $e) { echo 'TE'; } echo "\n";
echo "#2 ";


var_dump($o->np);
echo "#3 "; try { $x = @strlen($u, 1); } catch (ArgumentCountError $e) { echo 'ACE'; } echo "\n";
echo "#4 ";

var_dump("5 a" + 1);
echo "#5 done\n";
