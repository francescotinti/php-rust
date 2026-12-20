<?php
interface I{function __construct(int $a);} class P implements I{function __construct(int $a, $z = 0){}} class Q extends P{function __construct(?int $a = null){}} echo "ok";
