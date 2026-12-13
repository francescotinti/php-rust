<?php
class C { public static self $s; public static ?C $t = null; } C::$s = new C; try { C::$t = new stdClass; } catch (TypeError $e) { echo $e->getMessage(); }
