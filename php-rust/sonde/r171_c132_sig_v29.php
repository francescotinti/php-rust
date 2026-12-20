<?php
interface I{function m(int $a): string;} trait T{function m(int|float $a): string{return "t";}} class C implements I{use T;} echo (new C)->m(1);
