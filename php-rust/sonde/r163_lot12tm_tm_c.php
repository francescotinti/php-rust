<?php
trait T { function f(){ return [__TRAIT__, __METHOD__]; } } class M { use T; } var_dump((new M)->f(), __TRAIT__);
