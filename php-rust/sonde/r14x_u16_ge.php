<?php
function ge($a,$b){yield 1;}
echo "before\n";
iterator_to_array(ge(1));
echo "after\n";
