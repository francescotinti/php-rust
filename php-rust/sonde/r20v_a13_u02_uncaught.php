<?php
function f1($a,&...$r){return 1;}
function m1($a,$b){return f1(...[1]);}
echo "#1 start\n";
m1(b:1);
