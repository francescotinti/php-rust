<?php
class A { function m() { var_dump(isset($this)); } } (new A)->m();
