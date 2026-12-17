<?php
class C { #[\Deprecated(42)] function m() {} #[\Deprecated([1])] static function s() {} #[\NoDiscard(3)] function n() { return 1; } } $o = new C; $o->m(); try { C::s(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $o->n();
