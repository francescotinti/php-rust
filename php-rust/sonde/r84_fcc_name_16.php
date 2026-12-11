<?php
namespace N { function strlen($s) { return "mine"; } echo (strlen(...))("x"), (\strlen(...))("xy"); } namespace M { echo (strlen(...))("xyz"); }
