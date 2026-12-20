<?php
echo "before\n"; if (true) { class P{function m(): int{return 1;}} } class Q extends P{function m(): string{return "";}} echo "ok";
