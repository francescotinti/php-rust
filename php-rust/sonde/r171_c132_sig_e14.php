<?php
interface I{function __construct(int $a);} class P implements I{function __construct(int $a){}} class Q extends P{function __construct(string $a){}}
