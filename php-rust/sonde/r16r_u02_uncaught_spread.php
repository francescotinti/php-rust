<?php
class S{function m(...$r){return 1;}}
echo "#1 start\n";
(new S)->m(...['x'=>1,2]);
echo "#2 not reached\n";
