<?php
class S{static function s($a=0,...$r){return 1;}}
function go(){return S::s(...['x'=>1,2]);}
echo "#1 start\n";
try{go();}finally{echo "#2 fin\n";}
