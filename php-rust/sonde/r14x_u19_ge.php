<?php
function ge($a,$b){yield 1;}
echo "before\n";
foreach(ge(b:2) as $v){};
echo "after\n";
