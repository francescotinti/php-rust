<?php
class C { public static array $s = []; } try { C::$s = 1; } catch (TypeError $e) { echo $e->getMessage(); }
