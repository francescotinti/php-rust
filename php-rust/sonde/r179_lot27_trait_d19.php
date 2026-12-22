<?php
namespace N;
trait T {}
class C { use T {
 Wrong::method insteadof C; } }
