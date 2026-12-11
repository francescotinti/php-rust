<?php
namespace N; function f() { try { $x = nope2(...); } catch (\Error $e) { echo $e->getMessage(); } } f(); use function strtoupper as up; echo (up(...))("a"), (\strtolower(...))("B");
