<?php
class P extends ParseError {} function f() { throw new P("sub"); } f();
