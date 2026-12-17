<?php
#[\Deprecated(1.5)] function a() {} a(); #[\Deprecated(true)] function b() {} b(); #[\Deprecated(false)] function c() {} c(); #[\Deprecated(null)] function d() {} d(); #[\Deprecated(message: 7, since: 8)] function e() {} e(); #[\Deprecated("m", 9)] function f() {} f(); #[\Deprecated(1234)] function g() {} g();
