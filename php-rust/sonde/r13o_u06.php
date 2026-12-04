<?php
function f($a,$b){}
function h(){f(b:1);}
function k(){try{h();}finally{echo "fin\n";}}
k();
