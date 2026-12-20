<?php
echo "before\n"; class P{function m(): int{return 1;}} class Q extends P{function m(): string{return "";}} echo "ok";
