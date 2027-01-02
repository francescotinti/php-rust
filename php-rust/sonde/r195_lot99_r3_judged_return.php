<?php
set_error_handler(function($n,$s,$f,$l){ echo "ERR[$s]@$l\n"; return true; });
class A { static function foo(){ return 1; }
 static function r($m): ?callable { if($m==1){ try { return 'self::foo'; } finally { if($m==1) return null; } } return ['self','foo']; } }
var_dump(A::r(1)); var_dump(A::r(2)); var_dump(A::r(2));
