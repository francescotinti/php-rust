<?php
interface I {} class A implements I {} class C { public static I $i; public static A|int $u = 0; } C::$i = new A; C::$u = "5"; var_dump(C::$u); try { C::$i = new C; } catch (TypeError $e) { echo $e->getMessage(); }
