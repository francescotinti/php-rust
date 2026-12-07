<?php
function f(?int $a, int $b) { try { return 1; } catch (Exception $e) { return 2; } }
function g(?int $a, int $b) { return 1; }
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s,0,$n,$f,$l); });
echo "#1 "; try { echo f($u, 1.5); } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
echo "#2 "; try { echo @f($u, 1.5); } catch (ErrorException $e) { echo $e->getMessage(), '@', $e->getLine(); } echo "\n";
echo "#3 "; try { echo g($u, 1.5); } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
echo "#4 "; try { $r = f($u, 1.5); echo $r; } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
echo "#5 "; try { $r = f(b: 1.5, a: $u); echo $r; } catch (ErrorException $e) { echo $e->getMessage(); } echo "\n";
set_error_handler(function($n,$s,$f,$l){ echo "[$s]"; return true; });
echo "#6 "; echo f($u, 1.5); echo "\n";
echo "#7 "; echo @f($u, 1.5); echo "\n";
echo "#8 "; $r = f($u, 1.5); echo "\n";
echo "#9 "; echo f($u + 1, 1.5); echo "\n";
echo "#10 "; echo f($u ?: 1, 1.5), f([$u][0], 2.5); echo "\n";
restore_error_handler(); restore_error_handler();
echo "#11 "; echo f($u, 1.5); echo "\n";
echo "#12 "; $r = f($u, 1.5); echo "\n";
