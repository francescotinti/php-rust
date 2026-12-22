<?php
trait T { function a() { echo "a"; } function b() { echo "b"; } }
class M { use T { a as b; } }
(new M)->b();
