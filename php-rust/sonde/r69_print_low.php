<?php
$r = print 'x' and 0; var_dump($r);
print 'a' or print 'b'; echo "|"; print 'c' xor print 'd'; echo "|"; $x = print 'e' and print 'f'; var_dump($x);
$a = print 'q' . 'r' and false; var_dump($a); print 1 + 2 and 0; print !0 and 0; echo "\n";
var_dump(print 'x' ?: 5 and 0);  $z = !print 'm' and 1; var_dump($z);
var_dump(0 and print 'x' or 5); var_dump(1 or print 'y' and 0); var_dump(1 and print 'a' and 2 or 3); var_dump(1 xor print 'b' and 0); var_dump(0 or print 'c' xor 1);
var_dump(1 + print 'x' and 0); var_dump('a' . print 'y' or 0); var_dump(print ('p' and 0)); var_dump(true ? 1 : print 'z' and 0); var_dump(print print 'k' and 0);
$f = fn() => print 'x' and 0; var_dump($f()); if (print 'i' and 0) { echo 'T'; } else { echo 'F'; } echo (print 'e' and 1) ? 'Y' : 'N';
