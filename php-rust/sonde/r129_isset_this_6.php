<?php
class A { function m() { var_dump(isset($this->x), isset($this, $this->x), empty($this), isset($this, $u), !isset($this)); } } (new A)->m();
