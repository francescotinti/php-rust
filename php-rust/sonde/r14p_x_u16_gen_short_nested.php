<?php
function g($a,$b){yield 1;}
function o(){yield from g(1);}
foreach(o() as $v){}
