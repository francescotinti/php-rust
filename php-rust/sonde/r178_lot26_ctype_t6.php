<?php
trait T1 { public const Constant = 42; }
trait T2 { use T1;
 private const Constant = 42; }
