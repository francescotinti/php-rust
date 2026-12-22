<?php
trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } }
class M { use Hello, World { world as hello; } }
