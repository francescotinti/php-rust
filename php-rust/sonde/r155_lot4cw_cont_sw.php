<?php
foreach ([1, 2] as $v) { switch ($v) { case 1: continue; case 2: continue 2; } echo $v, "\n"; } switch (1) { case 1: continue; } function f() { switch (1) { default: continue; } } while (true) { switch (1) { case 1: while (true) { continue 2; } } break; } echo "ok\n";
