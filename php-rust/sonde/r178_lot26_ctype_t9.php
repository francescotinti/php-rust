<?php
trait T1 { public const int C = 1; }
trait T2 { public const string C = 1; }
class X { use T1, T2; }
