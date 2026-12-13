<?php
class A { static function s() { var_dump(isset($this), empty($this)); } } A::s();
