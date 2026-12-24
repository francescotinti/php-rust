<?php
function &f(){ } $x = f(); var_dump($x); function &g(){ return; } $y = g(); function h(){ } var_dump(h());
