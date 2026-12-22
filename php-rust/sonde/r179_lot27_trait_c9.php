<?php
trait Hello { function hello() { echo "H"; } }
class M { use Hello { hello as HELLO; } }
(new M)->hello();
