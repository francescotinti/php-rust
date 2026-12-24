<?php
class P { const C="p"; } class K extends P { function g(){ return eval("return parent::C;"); } function h(){ return eval("return new parent;"); } } var_dump((new K)->g(), get_class((new K)->h())); class Q { function g(){ return eval("return parent::C;"); } } try { (new Q)->g(); } catch (Error $e) { echo $e->getMessage(); }
