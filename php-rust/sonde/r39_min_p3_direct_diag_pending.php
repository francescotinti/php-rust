<?php
#[\Deprecated('old')] function od() { return 'od'; }
#[\Deprecated('old')] function odt() { try { return 'odt'; } finally { } }
function w() { return "5 apples" + 1; }
set_error_handler(function($n, $s, $f, $l) { echo "[H ", substr($s, 0, 20), "]"; return true; });
echo "#1 "; $x = $u . od(); echo "\n";
echo "#2 "; $x = $u . odt(); echo "\n";
echo "#3 "; $x = $u . trigger_error('t', E_USER_NOTICE); echo "\n";
echo "#4 "; $a = [1]; $x = "$a" . od(); echo "\n";
echo "#5 "; $x = w() . od(); echo "\n";
echo "#6 "; $x = [$u, od(), $v]; echo "\n";
echo "#7 "; $x = od() . $u; echo "\n";
echo "#8 "; $x = max($u, od()); echo "\n";
