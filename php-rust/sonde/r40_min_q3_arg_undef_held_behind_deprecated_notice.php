<?php
#[\Deprecated("use g")] function f($a = 0) { return 'f'; }
class K { #[\Deprecated] static function s($a) { return 's'; } }
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s,0,$n,$f,$l); });
echo "#1 "; try { echo f($u); } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
echo "#2 "; try { echo K::s($u); } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
echo "#3 "; try { echo f($u + 1); } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
echo "#4 "; try { echo "a{$u}b" . f(); } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
echo "#5 "; try { $x = $u; echo f(); } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
restore_error_handler();
set_error_handler(function($n,$s,$f,$l){ echo "[$s]"; return true; });
echo "#6 "; echo f($u), "\n";
echo "#7 "; echo K::s([$u][0]), "\n";
