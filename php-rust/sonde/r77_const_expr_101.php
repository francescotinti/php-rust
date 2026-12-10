<?php
function f($a = new ArrayObject([1], flags: 2)) { return count($a); } echo f();
echo "Done\n";
