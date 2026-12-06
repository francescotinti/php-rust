<?php
function f(int &...$r){return 1;}
$o=new stdClass;$v='abc';$w='1';
f($w,$v);
