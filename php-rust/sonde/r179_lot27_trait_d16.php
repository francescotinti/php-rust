<?php
trait T1 { function a() {} }
class C { use T1 { T1::a insteadof T1; } }
