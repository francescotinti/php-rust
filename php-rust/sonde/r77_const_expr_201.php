<?php
function fq($a = new ("ArrayObject")) { return get_class($a); } echo fq();
echo "Done\n";
