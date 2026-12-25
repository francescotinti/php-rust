<?php
function ref(&$r){} class M { function m(&$r){} static function s(&$r){} } array_map('ref',[1]); $q=[1,2]; usort($q,function(&$a,$b){return 0;}); array_map([new M,'m'],[1]); array_map('M::s',[1]); array_filter([1], fn(&$x) => true); preg_replace_callback('/a/', function(&$m){ return 'b'; }, 'a'); echo "end";
