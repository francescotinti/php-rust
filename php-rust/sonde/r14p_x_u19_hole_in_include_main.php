<?php
function f($a,$b,$c=1){}
function r(){return f(...['c'=>1,'a'=>1]);}
echo json_encode(array_map(fn($x)=>r(),[1]));
