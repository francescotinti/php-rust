<?php
set_error_handler(function($n,$s,$f,$l){ echo "ERR[$s]@$l\n"; return true; });
class B { static function foo(){ return 1; }
 static function r($m): ?callable { if($m==1){ try { return 'self::foo'; } finally { throw new Exception('f'); } } return 'self::foo'; } }
try { B::r(1); } catch(Exception $e){ echo "caught\n"; } var_dump(B::r(2));
