<?php
function ty(int $a,string $b,$c=3){return 1;}
echo "before\n";
ty(c:new stdClass,a:'q');
echo "after\n";
