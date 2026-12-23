<?php
function r(&$x){$x=9;} r(new stdClass); echo "ok\n"; function v(){return 1;} function r2(&$x){$x=9;} r2(v()); class O{ function v(){return 1;} static function s(){return 2;} } $o=new O; r2($o->v()); r2(O::s()); $f="strlen"; r2($f("ab")); class T{ static function r(&$x){$x=9;} function go(){ self::r(v()); echo "in\n"; } } (new T)->go(); T::r(v()); echo "end\n";
