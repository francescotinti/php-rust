<?php
interface I{function m();} interface J extends I{function m(): int;} interface K extends J{function m(): int;} class C implements K{function m(): int{return 1;}} echo "ok";
