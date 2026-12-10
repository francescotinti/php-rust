<?php
$b = new stdClass; $a = clone clone $b; var_dump($a == $b);
echo "Done\n";
