<?php
class K{function m($a,$b){return 1;} static function s(int $a,$b){return 1;}}
echo "before\n";
call_user_func_array([new K,'m'],['b'=>1]);
echo "after\n";
