<?php
trait Hello { function hello() { echo "H"; } }
class M { use Hello { hello as a; hello as a; } }
(new M)->a();
