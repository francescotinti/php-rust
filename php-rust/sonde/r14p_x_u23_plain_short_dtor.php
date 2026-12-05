<?php
function g($a,$b){return 1;}
class D{function __destruct(){echo "[d]";g(1);echo "[after]";}}
$d=new D;
echo "end\n";
