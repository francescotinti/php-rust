<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
$i = 5; $a = ['k' => 'v', 3 => 'w']; $n = 'i'; $o = new stdClass; $o->p = 'q';
echo "A ${i} B\n";
echo "A ${a['k']} ${a[3]} B\n";
echo "A ${$n} B\n";
echo "A ${n}th B\n";
echo <<<EOT
H ${i} ${a['k']}
EOT;
echo "\n";
echo "x{$a['k']}y{$o->p}z$o->p[0] $a[k] $a[3]\n";
