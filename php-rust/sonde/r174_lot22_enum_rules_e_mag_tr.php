<?php
trait T { function __construct() {} } enum Foo { use T; case A; } echo "x";
