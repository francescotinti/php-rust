<?php
function v(...$r){return $r;}
var_dump(v(...['a'=>1],...['b'=>2]));
v(...['a'=>1],...['a'=>2]);
