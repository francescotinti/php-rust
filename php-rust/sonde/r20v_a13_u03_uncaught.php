<?php
function g(...$r){return count($r);}
function m(...$r){return g(...$r);}
echo "#1 ",m(...['p'=>2],...[1,2]),"\n";
echo "#2 ",m(...['p'=>2],...[1]),"\n";
