<?php
enum E { case A; } #[\Deprecated(E::A)] function f() {} try { f(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } #[\Deprecated(since: "1", message: "x")] function g() {} g(); #[\Deprecated] function h() {} h(); #[\NoDiscard] function k() { return 1; } k();
