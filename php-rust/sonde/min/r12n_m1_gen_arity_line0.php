<?php
function g2($a,$b){yield $a+$b;}
class G{static function s($a,$b){yield 1;}}
try{foreach(g2(1) as $v){}}catch(Error $e){echo "#1 ",$e->getLine(),"\n";}
try{iterator_to_array(G::s(1));}catch(Error $e){echo "#2 ",$e->getLine(),"\n";}
try{iterator_to_array(g2(...[1]));}catch(Error $e){echo "#3 ",$e->getLine(),"\n";}
try{$g=g2(1);foreach($g as $v){}}catch(Error $e){echo "#4 ",$e->getLine(),"\n";}
iterator_to_array(g2(1));
