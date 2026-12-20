<?php
echo "before\n"; interface I{} class P implements I{function m(): int{return 1;}} class Q extends P{function m(): string{return "";}} echo "ok";
