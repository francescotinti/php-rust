<?php
var_dump(function_exists('__phpr_deprecated'), is_callable('__phpr_deprecated'));
function f(){ try { return __phpr_deprecated([]); } catch (Error $e) { return get_class($e); } }
var_dump(f());
