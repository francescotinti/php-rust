<?php
echo "before\n"; trait T{} class P{function m(): int{return 1;}} class Q extends P{use T; function m(): string{return "";}} echo "ok";
