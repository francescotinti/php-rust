<?php
function tn(?int $a, int $b = 5, float ...$r){ try { return [$a,$b,$r]; } catch(Exception $e){ return 0; } }
function tt(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
function ok(){ try { return 1; } catch(Exception $e){ return 0; } }
$o=new stdClass;
echo "#1 "; try { @tn(null, 1.5, $o->np); } catch(TypeError $e){ echo 'TE'; } echo "\n";
echo "#2 "; echo ok(); echo "\n";
echo "#3 done\n";
