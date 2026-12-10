<?php
$g = (function () { yield 1; })(); echo get_class($g);
echo "Done\n";
