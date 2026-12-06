<?php
function g($a,$b){yield 1;}
function h(){foreach(g(1) as $x){echo $x;}}
h();
