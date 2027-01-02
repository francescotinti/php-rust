// (segmento del prelude — concatenato via include_str! in lower/mod.rs;
//  NIENTE <?php qui: il tag di apertura vive solo in core.php)
// The directory OOP surface: dir()/getdir() return a Directory whose read()/
// rewind()/close() delegate to the procedural readdir/rewinddir/closedir over a
// stored opendir() handle. Property order (path, handle) and the exposed handle
// resource match the internal class var_dump byte-for-byte.
class Directory {
    public $path = '';
    public $handle;
    public function read($dir_handle = null) {
        return readdir($dir_handle ?? $this->handle);
    }
    public function rewind($dir_handle = null) {
        rewinddir($dir_handle ?? $this->handle);
    }
    public function close($dir_handle = null) {
        closedir($dir_handle ?? $this->handle);
    }
}
interface SeekableIterator extends Iterator {
    public function seek(int $offset);
}
// SPL: iteratore vuoto e filtro-regex (doctrine/persistence FileClassLocator
// filtra i file di mapping con RegexIterator::MATCH; GET_MATCH sostituisce
// current() con l'array dei match; le chiavi dell'inner sono preservate).
class EmptyIterator implements Iterator {
    public function current(): mixed { throw new BadMethodCallException('Accessing the value of an EmptyIterator'); }
    public function key(): mixed { throw new BadMethodCallException('Accessing the key of an EmptyIterator'); }
    public function next(): void {}
    public function rewind(): void {}
    public function valid(): bool { return false; }
}
class RegexIterator implements Iterator {
    const USE_KEY = 1;
    const INVERT_MATCH = 2;
    const MATCH = 0;
    const GET_MATCH = 1;
    const ALL_MATCHES = 2;
    const SPLIT = 3;
    const REPLACE = 4;
    public $replacement = null;
    private $__it;
    private $__regex;
    private $__mode;
    private $__flags;
    private $__pregFlags;
    private $__cur;
    public function __construct($iterator, $pattern, $mode = self::MATCH, $flags = 0, $pregFlags = 0) {
        $this->__it = $iterator;
        $this->__regex = $pattern;
        $this->__mode = $mode;
        $this->__flags = $flags;
        $this->__pregFlags = $pregFlags;
    }
    public function getInnerIterator() { return $this->__it; }
    public function getRegex() { return $this->__regex; }
    public function getMode() { return $this->__mode; }
    public function getFlags() { return $this->__flags; }
    public function getPregFlags() { return $this->__pregFlags; }
    public function setFlags(int $flags) { $this->__flags = $flags; }
    public function setPregFlags(int $pregFlags) { $this->__pregFlags = $pregFlags; }
    public function setMode(int $mode) {
        if ($mode < 0 || $mode > 4) { throw new ValueError('RegexIterator::setMode(): Argument #1 ($mode) must be RegexIterator::MATCH, RegexIterator::GET_MATCH, RegexIterator::ALL_MATCHES, RegexIterator::SPLIT, or RegexIterator::REPLACE'); }
        $this->__mode = $mode;
    }
    private function __advance() {
        while ($this->__it->valid()) {
            $v = $this->__it->current();
            $subject = ($this->__flags & self::USE_KEY) === self::USE_KEY ? $this->__it->key() : $v;
            if ($this instanceof RecursiveRegexIterator && is_array($v)) { if ($v) { $this->__cur = $v; return; } $this->__it->next(); continue; } // (lot 91) the recursive one takes any non-empty array: its children are matched one level down
            if (is_array($subject)) { $this->__it->next(); continue; } // (Zend: an array value is never accepted, whatever the flags)
            $m = array();
            if ($this->__mode === self::ALL_MATCHES) {
                $ok = preg_match_all($this->__regex, (string)$subject, $m, $this->__pregFlags) > 0;
            } else {
                $ok = preg_match($this->__regex, (string)$subject, $m) === 1;
            }
            if (($this->__flags & self::INVERT_MATCH) === self::INVERT_MATCH) { $ok = !$ok; }
            if ($ok) {
                if ($this->__mode === self::GET_MATCH || $this->__mode === self::ALL_MATCHES) { $this->__cur = $m; }
                elseif ($this->__mode === self::SPLIT) { $this->__cur = preg_split($this->__regex, (string)$subject, -1, $this->__pregFlags); }
                elseif ($this->__mode === self::REPLACE) { $this->__cur = preg_replace($this->__regex, (string)$this->replacement, (string)$subject); }
                else { $this->__cur = $v; }
                return;
            }
            $this->__it->next();
        }
    }
    public function rewind(): void { $this->__it->rewind(); $this->__advance(); }
    public function valid(): bool { return $this->__it->valid(); }
    public function current(): mixed { return $this->__cur; }
    public function key(): mixed { return $this->__it->key(); }
    public function next(): void { $this->__it->next(); $this->__advance(); }
}
// La variante ricorsiva: stesso filtro, con la discesa delegata all'iteratore
// interno (WordPress la usa per lo scan dei template dei block theme — spesso
// solo per la costante GET_MATCH ereditata, passata a un RegexIterator).
class RecursiveRegexIterator extends RegexIterator implements RecursiveIterator {
    public function hasChildren(): bool { return $this->getInnerIterator()->hasChildren(); }
    public function getChildren(): RecursiveRegexIterator {
        return new static($this->getInnerIterator()->getChildren(), $this->getRegex(), $this->getMode(), $this->getFlags(), 0);
    }
}
// SplFileInfo + the directory-iterator family (Composer's Filesystem: rm -rf
// via CHILD_FIRST, copy-tree via SELF_FIRST + getSubPathname). The recursive
// iterator SNAPSHOTS the traversal at rewind() -- Composer's uses (delete after
// yield, copy) are order-compatible; live-mutation semantics, CATCH_GET_CHILD
// and the flag combinations beyond SKIP_DOTS/CURRENT_AS_PATHNAME are residues.
class SplFileInfo {
    protected $__path;
    public function __construct($path) {
        if (is_string($path) && strpos($path, "\0") !== false) { throw new ValueError('SplFileInfo::__construct(): Argument #1 ($filename) must not contain any null bytes'); }
        // spl_filesystem_info_set_filename: trailing slashes go, the last character stays.
        if (is_string($path)) { $n = strlen($path); while ($n > 1 && $path[$n - 1] === '/') { $n--; } $path = substr($path, 0, $n); }
        $this->__path = $path;
    }
    // (S-195 lot 75) Zend's "path" of a file name: what precedes its last slash ('' when there is none).
    private static function __sfiP($f) { $n = strlen($f); while ($n > 1 && $f[$n - 1] !== '/') { $n--; } return substr($f, 0, $n ? $n - 1 : 0); }
    private static function __sfiN($f) { $l = strlen(self::__sfiP($f)); return $l && $l < strlen($f) ? substr($f, $l + 1) : $f; }
    private function __sfiF() { if ($this->__path === null) { throw new Error('Object not initialized'); } return (string) $this->__path; }
    public function __debugInfo() {
        $r = __spl_members($this);
        $f = (string) $this->__path;
        $r["\0SplFileInfo\0pathName"] = $f;
        if ($this->__path !== null) { $r["\0SplFileInfo\0fileName"] = $this instanceof SplTempFileObject ? $f : self::__sfiN($f); }
        if ($this instanceof DirectoryIterator) { $r["\0DirectoryIterator\0glob"] = $this instanceof GlobIterator; $r["\0RecursiveDirectoryIterator\0subPathName"] = $this instanceof RecursiveDirectoryIterator ? $this->getSubPath() : ''; }
        return $r;
    }
    public function getPathname() { return $this->__path ?? ''; }
    public function isDir() { return is_dir($this->__sfiF()); }
    public function isFile() { return is_file($this->__sfiF()); }
    public function isLink() { return is_link($this->__sfiF()); }
    public function getFilename() { return self::__sfiN($this->__sfiF()); }
    public function getBasename($suffix = '') { return basename(self::__sfiN($this->__sfiF()), $suffix); }
    public function getPath() { return self::__sfiP((string) $this->__path); }
    public function getRealPath() { return $this->__path === null ? false : realpath($this->__path); }
    public function getSize() { return $this->__st('filesize', 'getSize'); }
    public function getPerms() { return $this->__st('fileperms', 'getPerms'); }
    public function getMTime() { return $this->__st('filemtime', 'getMTime'); }
    public function isReadable() { return is_readable($this->__sfiF()); }
    public function isWritable() { return is_writable($this->__sfiF()); }
    public function getExtension() {
        $f = basename(self::__sfiN($this->__sfiF()));
        $p = strrpos($f, '.');
        return $p === false ? '' : substr($f, $p + 1);
    }
    public function __toString() { return $this->__path ?? ''; }
    // (S-195 lot 72) the stat getters and the class setters that were "Call to undefined method".
    private $__fileClass = 'SplFileObject'; private $__infoClass = 'SplFileInfo';
    private function __st($fn, $name, $what = 'stat') { $p = $this->__sfiF(); if (!file_exists($p) && !is_link($p)) { throw new RuntimeException("SplFileInfo::$name(): $what failed for $p"); } return $fn($p); }
    public function getInode() { return $this->__st('fileinode', 'getInode'); }
    public function getGroup() { return $this->__st('filegroup', 'getGroup'); }
    public function getOwner() { return $this->__st('fileowner', 'getOwner'); }
    public function getATime() { return $this->__st('fileatime', 'getATime'); }
    public function getCTime() { return $this->__st('filectime', 'getCTime'); }
    public function getType() { return $this->__st('filetype', 'getType', 'Lstat'); }
    public function isExecutable() { return is_executable($this->getPathname()); }
    public function getLinkTarget() { $p = $this->__sfiF(); if (!is_link($p)) { throw new RuntimeException("Unable to read link $p, error: " . (file_exists($p) ? 'Invalid argument' : 'No such file or directory')); } return readlink($p); }
    private static function __cls($fn, $c, $base, $orNull = '') { if (!is_string($c) || !is_a($c, $base, true)) { throw new TypeError("SplFileInfo::$fn(): Argument #1 (\$class) must be a class name derived from $base$orNull, " . (is_string($c) ? $c : get_debug_type($c)) . ' given'); } return $c; }
    public function setFileClass($class = 'SplFileObject') { $this->__fileClass = self::__cls('setFileClass', $class, 'SplFileObject'); }
    public function setInfoClass($class = 'SplFileInfo') { $this->__infoClass = self::__cls('setInfoClass', $class, 'SplFileInfo'); }
    public function getFileInfo($class = null) { $c = $class === null ? $this->__infoClass : self::__cls('getFileInfo', $class, $this->__infoClass, ' or null'); return new $c($this->getPathname()); }
    public function getPathInfo($class = null) { $c = $class === null ? $this->__infoClass : self::__cls('getPathInfo', $class, $this->__infoClass, ' or null'); $p = $this->getPathname(); return $p === '' ? null : new $c(dirname($p)); }
    public function openFile($mode = 'r', $useIncludePath = false, $context = null) { $c = $this->__fileClass; try { return new $c($this->getPathname(), $mode); } catch (RuntimeException $e) { throw new RuntimeException(str_replace('SplFileObject::__construct(', 'SplFileInfo::openFile(', $e->getMessage())); } }
}
// SplFileObject / SplTempFileObject: the SPL file-handle layer over the fopen
// family (symfony BinaryFileResponse streams responses through them). Modelled:
// construction, the f* passthroughs, eof/rewind, fstat. Residues: the
// line-iterator protocol (current/next/key/valid, READ_CSV and friends), the
// $useIncludePath/$context constructor args, flock's by-ref $wouldBlock.
class SplFileObject extends SplFileInfo implements RecursiveIterator, SeekableIterator {
    const DROP_NEW_LINE = 1; const READ_AHEAD = 2; const SKIP_EMPTY = 4; const READ_CSV = 8;
    protected $__fh;
    // (S-195 lot 73) the line-iterator state of spl_directory.c: current line, current CSV row, line number.
    private $__line = null; private $__row = null; private $__ln = 0; private $__sfl = 0; private $__max = 0;
    private $__csv = [',', '"', '\\']; private $__escDef = true; private $__over = null;
    private $__mode = 'r';
    public function __debugInfo() { $r = parent::__debugInfo(); $r["\0SplFileObject\0openMode"] = $this->__mode; $r["\0SplFileObject\0delimiter"] = $this->__csv[0]; $r["\0SplFileObject\0enclosure"] = $this->__csv[1]; return $r; }
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public function __construct($filename, $mode = 'r', $useIncludePath = false, $context = null) {
        if ($this->__fh !== null) { throw new Error('Cannot call constructor twice'); }
        if (!is_string($mode)) { throw new TypeError('SplFileObject::__construct(): Argument #2 ($mode) must be of type string, ' . get_debug_type($mode) . ' given'); }
        if (is_string($filename) && strpos($filename, "\0") !== false) { throw new ValueError('SplFileObject::__construct(): Argument #1 ($filename) must not contain any null bytes'); }
        $this->__path = $filename; $this->__mode = $this instanceof SplTempFileObject ? 'wb' : $mode;
        if (strpos($filename, '://') === false && is_dir($filename)) { throw new LogicException('Cannot use SplFileObject with directories'); }
        // Zend turns the open warning into the exception without calling a user error handler.
        $h = (strpos($filename, '://') === false && ($mode[0] ?? '') === 'r' && !file_exists($filename)) ? false : @fopen($filename, $mode);
        if ($h === false) {
            throw new RuntimeException("SplFileObject::__construct($filename): Failed to open stream: No such file or directory");
        }
        $this->__fh = $h;
    }
    private static function __sfoN($fn, $a, $min, $max) { $n = count($a); if ($n < $min || $n > $max) { $w = $n < $min ? $min : $max; throw new ArgumentCountError("SplFileObject::$fn() expects " . ($min === $max ? 'exactly' : ($n < $min ? 'at least' : 'at most')) . " $w argument" . ($w === 1 ? '' : 's') . ", $n given"); } return array_values($a); }
    private static function __sfoInt($fn, $name, $v) { if (is_int($v)) { return $v; } if (is_bool($v) || is_float($v) || (is_string($v) && is_numeric($v))) { return (int) $v; } throw new TypeError("SplFileObject::$fn(): Argument #1 (\$$name) must be of type int, " . get_debug_type($v) . ' given'); }
    private static function __sfoCh($fn, $n, $name, $v) { if (strlen($v) !== 1) { throw new ValueError("SplFileObject::$fn(): Argument #$n (\$$name) must be a single character"); } return $v; }
    private static function __sfoEsc($fn, $n, $v) { if (strlen($v) > 1) { throw new ValueError("SplFileObject::$fn(): Argument #$n (\$escape) must be empty or a single character"); } return $v; }
    private function __sfoFree() { $this->__line = null; $this->__row = null; }
    private function __sfoReadEx($silent, $add, $csv) {
        $this->__sfoFree();
        if (feof($this->__fh)) { if (!$silent) { throw new RuntimeException('Cannot read from file ' . $this->__path); } return false; }
        $buf = $this->__max > 0 ? fgets($this->__fh, $this->__max + 1) : fgets($this->__fh);
        if ($buf === false) { $this->__line = ''; }
        else {
            if (!$csv && ($this->__sfl & 1) && substr($buf, -1) === "\n") { $buf = substr($buf, 0, -1); if (substr($buf, -1) === "\r") { $buf = substr($buf, 0, -1); } }
            $this->__line = $buf;
        }
        $this->__ln += $add;
        return true;
    }
    private function __sfoEmpty() { $l = $this->__line; return $l === '' || (($this->__sfl & 9) === 9 && ($l === "\n" || $l === "\r\n")); }
    private function __sfoCsv($d, $e, $esc, $silent) {
        do {
            $pos = ftell($this->__fh);
            if (!$this->__sfoReadEx($silent, $this->__line !== null ? 1 : 0, true)) { return false; }
        } while ($this->__sfoEmpty() && ($this->__sfl & 4));
        // Zend hands the line to php_fgetcsv, which reads on while an enclosure is open: read the row again from the line start.
        $row = false;
        if ($this->__line !== '') { $row = ($pos !== false && fseek($this->__fh, $pos) === 0) ? fgetcsv($this->__fh, null, $d, $e, $esc) : str_getcsv($this->__line, $d, $e, $esc); }
        $this->__row = $row === false ? [null] : $row;
        return $this->__row;
    }
    private function __sfoLineEx($silent) {
        if ($this->__sfl & 8) { return $this->__sfoCsv($this->__csv[0], $this->__csv[1], $this->__csv[2], $silent) !== false; }
        if ($this->__over === null) { $this->__over = (new ReflectionMethod($this, 'getCurrentLine'))->getDeclaringClass()->getName() !== 'SplFileObject'; }
        if (!$this->__over) { return $this->__sfoReadEx($silent, $this->__line !== null ? 1 : 0, false); }
        $this->__sfoFree();
        if (feof($this->__fh)) { if (!$silent) { throw new RuntimeException('Cannot read from file ' . $this->__path); } return false; }
        $r = $this->getCurrentLine();
        if (!is_string($r)) { throw new TypeError(static::class . '::getCurrentLine(): Return value must be of type string, ' . get_debug_type($r) . ' returned'); }
        if ($this->__line !== null || $this->__row !== null) { $this->__ln++; }
        $this->__sfoFree();
        $this->__line = $r;
        return true;
    }
    private function __sfoLine($silent) {
        $r = $this->__sfoLineEx($silent);
        while (($this->__sfl & 4) && $r && $this->__sfoEmpty()) { $this->__sfoFree(); $r = $this->__sfoLineEx($silent); }
        return $r;
    }
    public function rewind() {
        if (!rewind($this->__fh)) { throw new RuntimeException('Cannot rewind file ' . $this->__path); }
        $this->__sfoFree(); $this->__ln = 0;
        if ($this->__sfl & 2) { $this->__sfoLine(true); }
    }
    public function eof() { return feof($this->__fh); }
    public function valid() { if ($this->__sfl & 2) { return $this->__line !== null || $this->__row !== null; } return !feof($this->__fh); }
    public function fgets() { $this->__sfoReadEx(false, 1, false); return $this->__line; }
    public function getCurrentLine() { $this->__sfoReadEx(false, 1, false); return $this->__line; }
    public function current() {
        if ($this->__line === null && $this->__row === null) { $this->__sfoLine(true); }
        if ($this->__line !== null && (!($this->__sfl & 8) || $this->__row === null)) { return $this->__line; }
        return $this->__row ?? false;
    }
    public function key() { return $this->__ln; }
    public function next() { $this->__sfoFree(); if ($this->__sfl & 2) { $this->__sfoLine(true); } $this->__ln++; }
    public function seek(...$a) {
        $a = self::__sfoN('seek', $a, 1, 1); $line = self::__sfoInt('seek', 'line', $a[0]);
        if ($line < 0) { throw new ValueError('SplFileObject::seek(): Argument #1 ($line) must be greater than or equal to 0'); }
        $this->rewind();
        for ($i = 0; $i < $line; $i++) { if (!$this->__sfoLine(true)) { return; } }
        if ($line > 0 && !($this->__sfl & 2)) { $this->__ln++; $this->__sfoFree(); }
    }
    public function __toString(): string { if ($this->__line === null) { $this->__sfoLine(false); } return $this->__line; }
    public function hasChildren() { return false; }
    public function getChildren() { return null; }
    public function getFlags() { return $this->__sfl; }
    public function setFlags(...$a) { $a = self::__sfoN('setFlags', $a, 1, 1); $this->__sfl = self::__sfoInt('setFlags', 'flags', $a[0]); }
    public function getMaxLineLen() { return $this->__max; }
    public function setMaxLineLen(...$a) { $a = self::__sfoN('setMaxLineLen', $a, 1, 1); $n = self::__sfoInt('setMaxLineLen', 'maxLength', $a[0]); if ($n < 0) { throw new ValueError('SplFileObject::setMaxLineLen(): Argument #1 ($maxLength) must be greater than or equal to 0'); } $this->__max = $n; }
    public function getCsvControl() { return $this->__csv; }
    public function setCsvControl($separator = ',', $enclosure = '"', $escape = null) {
        $d = self::__sfoCh('setCsvControl', 1, 'separator', $separator); $e = self::__sfoCh('setCsvControl', 2, 'enclosure', $enclosure);
        if ($escape === null) { __deprecated_from_caller('SplFileObject::setCsvControl(): the $escape parameter must be provided as its default value will change'); $esc = '\\'; }
        else { $esc = self::__sfoEsc('setCsvControl', 3, $escape); $this->__escDef = false; }
        $this->__csv = [$d, $e, $esc];
    }
    public function fgetcsv($separator = null, $enclosure = null, $escape = null) {
        $d = $separator === null ? $this->__csv[0] : self::__sfoCh('fgetcsv', 1, 'separator', $separator);
        $e = $enclosure === null ? $this->__csv[1] : self::__sfoCh('fgetcsv', 2, 'enclosure', $enclosure);
        if ($escape === null) { if ($this->__escDef) { __deprecated_from_caller('SplFileObject::fgetcsv(): the $escape parameter must be provided, as its default value will change, either explicitly or via SplFileObject::setCsvControl()'); } $esc = $this->__csv[2]; }
        else { $esc = self::__sfoEsc('fgetcsv', 3, $escape); }
        return $this->__sfoCsv($d, $e, $esc, true);
    }
    public function fputcsv(...$a) {
        $a = self::__sfoN('fputcsv', $a, 1, 5);
        $d = ($a[1] ?? null) === null ? $this->__csv[0] : self::__sfoCh('fputcsv', 2, 'separator', $a[1]);
        $e = ($a[2] ?? null) === null ? $this->__csv[1] : self::__sfoCh('fputcsv', 3, 'enclosure', $a[2]);
        if (($a[3] ?? null) === null) { if ($this->__escDef) { __deprecated_from_caller('SplFileObject::fputcsv(): the $escape parameter must be provided, as its default value will change, either explicitly or via SplFileObject::setCsvControl()'); } $esc = $this->__csv[2]; }
        else { $esc = self::__sfoEsc('fputcsv', 4, $a[3]); }
        return fputcsv($this->__fh, $a[0], $d, $e, $esc, $a[4] ?? "\n");
    }
    public function fread($length) { if ($length <= 0) { throw new ValueError('SplFileObject::fread(): Argument #1 ($length) must be greater than 0'); } return fread($this->__fh, $length); }
    public function fwrite($data, $length = null) { return $length === null ? fwrite($this->__fh, $data) : fwrite($this->__fh, $data, $length); }
    public function fgetc() { $this->__sfoFree(); $c = fgetc($this->__fh); if ($c === "\n") { $this->__ln++; } return $c; }
    public function fseek($offset, $whence = SEEK_SET) { $this->__sfoFree(); return fseek($this->__fh, $offset, $whence); }
    public function ftell() { return ftell($this->__fh); }
    public function fpassthru() { return fpassthru($this->__fh); }
    public function fstat() { return fstat($this->__fh); }
    public function ftruncate($size) { if ($size < 0) { throw new ValueError('SplFileObject::ftruncate(): Argument #1 ($size) must be greater than or equal to 0'); } return ftruncate($this->__fh, $size); }
    public function fflush() { return fflush($this->__fh); }
    public function fscanf($format, &...$vars) {
        $this->__sfoReadEx(false, $this->__line !== null ? 1 : 0, false);
        if (trim($this->__line) === '') { return $vars ? -1 : null; } // input exhausted before the first conversion
        $r = sscanf($this->__line, $format);
        if (!$vars || !is_array($r)) { return $r; }
        $n = 0;
        foreach ($vars as $i => $_) { $vars[$i] = $r[$i] ?? null; if (isset($r[$i])) { $n++; } }
        return $n;
    }
    public function flock($operation, &$wouldBlock = null) { return flock($this->__fh, $operation, $wouldBlock); }
}
class SplTempFileObject extends SplFileObject {
    public function __construct($maxMemory = 2097152) {
        $d = null; $maxMemory = __spl_int('SplTempFileObject::__construct', 1, 'maxMemory', $maxMemory, $d);
        if ($d !== null) { __deprecated_from_caller($d); }
        parent::__construct($maxMemory < 0 ? 'php://memory' : (func_num_args() ? "php://temp/maxmemory:$maxMemory" : 'php://temp'), 'w+b');
    }
    // Zend gives the temporary file an empty path: the whole URI is its file name.
    public function getFilename() { return $this->__path; }
    public function getPath() { return ''; }
}
// FilesystemIterator: DirectoryIterator with flag-shaped key()/current() and
// (by default) dot entries skipped. Oracle-pinned on 8.5: SKIP_DOTS is in the
// DEFAULT flags but an explicit flags argument without it DOES surface `.`/`..`
// (Symfony Filesystem::remove spreads `[...new FilesystemIterator($dir, ...)]`).
// Own private state: DirectoryIterator's fields are private (name-mangled).
class FilesystemIterator extends DirectoryIterator {
    const CURRENT_MODE_MASK = 240; const CURRENT_AS_PATHNAME = 32; const CURRENT_AS_FILEINFO = 0; const CURRENT_AS_SELF = 16;
    const KEY_MODE_MASK = 3840; const KEY_AS_PATHNAME = 0;
    const FOLLOW_SYMLINKS = 16384; const KEY_AS_FILENAME = 256;
    const NEW_CURRENT_AND_KEY = 256; const OTHER_MODE_MASK = 28672;
    const SKIP_DOTS = 4096; const UNIX_PATHS = 8192;
    private $__fsdir;
    private $__fsnames = [];
    private $__fspos = 0;
    private $__fsflags;
    // Default = KEY_AS_PATHNAME | CURRENT_AS_FILEINFO | SKIP_DOTS.
    public function __construct($directory, $flags = 4096) {
        self::__dirArg('FilesystemIterator', $directory);
        if (!is_dir($directory)) {
            throw new UnexpectedValueException("FilesystemIterator::__construct($directory): Failed to open directory: No such file or directory");
        }
        parent::__construct($directory);
        $this->__fsdir = rtrim($directory, '/');
        $this->__fsflags = $flags;
        // Zend iterates in readdir (OS) order, not scandir's sorted default.
        $names = scandir($directory, SCANDIR_SORT_NONE);
        if (($flags & self::SKIP_DOTS) === self::SKIP_DOTS) {
            $keep = [];
            foreach ($names as $n) { if ($n !== '.' && $n !== '..') { $keep[] = $n; } }
            $names = $keep;
        }
        $this->__fsnames = $names;
        $this->__fssync();
    }
    private function __fscur() { return $this->__fsdir . '/' . $this->__fsnames[$this->__fspos]; }
    private function __fssync() {
        if ($this->__fspos < count($this->__fsnames)) { $this->__path = $this->__fscur(); }
    }
    public function rewind(): void { $this->__fspos = 0; $this->__fssync(); }
    public function valid(): bool { return $this->__fspos < count($this->__fsnames); }
    public function next(): void { $this->__fspos++; $this->__fssync(); }
    public function seek($offset): void {
        if ($offset < $this->__fspos) { $this->rewind(); }
        while ($this->__fspos < $offset) { if (!$this->valid()) { throw new OutOfBoundsException("Seek position $offset is out of range"); } $this->next(); }
    }
    public function key(): mixed {
        if (($this->__fsflags & self::KEY_AS_FILENAME) === self::KEY_AS_FILENAME) {
            return $this->__fsnames[$this->__fspos];
        }
        return $this->__fscur();
    }
    public function current(): mixed {
        if (($this->__fsflags & self::CURRENT_AS_PATHNAME) === self::CURRENT_AS_PATHNAME) {
            return $this->__fscur();
        }
        if (($this->__fsflags & self::CURRENT_AS_SELF) === self::CURRENT_AS_SELF) {
            return $this;
        }
        return new SplFileInfo($this->__fscur());
    }
    public function isDot(): bool {
        $n = $this->__fsnames[$this->__fspos] ?? '';
        return $n === '.' || $n === '..';
    }
    public function getFlags() { return $this->__fsflags & 32752; }
    public function setFlags($flags) { $this->__fsflags = $flags & 32752; }
}
// DirectoryIterator (flat, dots included): the native iterator is the current
// entry, like RecursiveDirectoryIterator below (Symfony Console's completion
// command scans /etc/bash_completion.d with it).
class DirectoryIterator extends SplFileInfo implements SeekableIterator {
    private $__dir;
    private $__names = [];
    private $__pos = 0;
    protected static function __dirArg($c, $d) {
        if (is_string($d) && strpos($d, "\0") !== false) { throw new ValueError($c . '::__construct(): Argument #1 ($directory) must not contain any null bytes'); }
        if ($d === '') { throw new ValueError($c . '::__construct(): Argument #1 ($directory) must not be empty'); }
    }
    private function __diOk() { if ($this->__dir === null) { throw new Error('Object not initialized'); } }
    public function __construct($directory) {
        if ($this->__dir !== null) { throw new Error('Directory object is already initialized'); }
        if (!($this instanceof FilesystemIterator)) { self::__dirArg('DirectoryIterator', $directory); }
        $this->__path = $directory;
        if (!is_dir($directory)) {
            throw new UnexpectedValueException("DirectoryIterator::__construct($directory): Failed to open directory: No such file or directory");
        }
        $this->__dir = rtrim($directory, '/');
        // Zend iterates in readdir (OS) order, not scandir's sorted default.
        $this->__names = scandir($directory, SCANDIR_SORT_NONE);
        $this->__disync();
    }
    // NB: helper names are per-class unique (__dicur/__disync) — phpr resolves
    // $this->privateMethod() on the RECEIVER's class, so a same-named private
    // in a subclass (RecursiveDirectoryIterator's __sync) would be picked from
    // this ctor's chain and rejected as inaccessible (engine gap: private
    // method shadowing; props already handle this via storage keys).
    private function __dicur() { return $this->__dir . '/' . $this->__names[$this->__pos]; }
    private function __disync() {
        if ($this->__pos < count($this->__names)) { $this->__path = $this->__dicur(); }
    }
    public function rewind(): void { $this->__diOk(); $this->__pos = 0; $this->__disync(); }
    public function valid(): bool { $this->__diOk(); return $this->__pos < count($this->__names); }
    public function next(): void { $this->__diOk(); $this->__pos++; $this->__disync(); }
    public function seek($offset): void {
        $this->__diOk();
        if ($offset < $this->__pos) { $this->rewind(); }
        while ($this->__pos < $offset) { if (!$this->valid()) { throw new OutOfBoundsException("Seek position $offset is out of range"); } $this->next(); }
    }
    public function key(): mixed { $this->__diOk(); return $this->__pos; }
    public function current(): mixed { $this->__diOk(); return $this; }
    public function isDot(): bool {
        $this->__diOk();
        $n = $this->__names[$this->__pos] ?? '';
        return $n === '.' || $n === '..';
    }
    // Zend: DirectoryIterator stringifies to the current entry's FILENAME
    // (SplFileInfo's inherited one would give the pathname) — wp-cli builds
    // "$dir/$filename" include paths from it.
    public function __toString(): string { return $this->getFilename(); }
}
class RecursiveDirectoryIterator extends FilesystemIterator implements RecursiveIterator {
    private $__dir;
    private $__flags;
    private $__names = [];
    private $__pos = 0;
    private $__sub = ''; // path of this level relative to the traversal root
    public function __construct($directory, $flags = 0) {
        // Validate BEFORE chaining up: the parent (FilesystemIterator) throws
        // its own-branded message, but a bad directory must report
        // "RecursiveDirectoryIterator::__construct(...)".
        self::__dirArg('RecursiveDirectoryIterator', $directory);
        if (!is_dir($directory)) {
            throw new UnexpectedValueException("RecursiveDirectoryIterator::__construct($directory): Failed to open directory: No such file or directory");
        }
        parent::__construct($directory, $flags);
        $this->__dir = rtrim($directory, '/');
        $this->__flags = $flags;
        // Zend iterates in readdir (OS) order, not scandir's sorted default.
        $names = scandir($directory, SCANDIR_SORT_NONE);
        if (($flags & self::SKIP_DOTS) === self::SKIP_DOTS) {
            $keep = [];
            foreach ($names as $n) { if ($n !== '.' && $n !== '..') { $keep[] = $n; } }
            $names = $keep;
        }
        $this->__names = $names;
        $this->__sync();
    }
    private function __cur() { return $this->__dir . '/' . $this->__names[$this->__pos]; }
    // The native iterator *is* the current entry: every inherited SplFileInfo
    // accessor (getFilename/getPathname/isDir/...) reflects the position; Symfony
    // Finder's RecursiveDirectoryIterator::current() is built on exactly that.
    private function __sync() {
        if ($this->__pos < count($this->__names)) { $this->__path = $this->__cur(); }
    }
    public function rewind(): void { $this->__pos = 0; $this->__sync(); }
    public function valid(): bool { return $this->__pos < count($this->__names); }
    public function next(): void { $this->__pos++; $this->__sync(); }
    public function key(): mixed { return $this->__cur(); }
    public function current(): mixed {
        if (($this->__flags & self::CURRENT_AS_PATHNAME) === self::CURRENT_AS_PATHNAME) { return $this->__cur(); }
        return new SplFileInfo($this->__cur());
    }
    public function hasChildren($allowLinks = false) {
        // The native RDI never descends into the dot entries -- without this
        // guard a traversal WITHOUT SKIP_DOTS recurses into `.` forever
        // (doctrine/persistence's SymfonyFileLocator iterates dots included).
        $n = $this->__names[$this->__pos] ?? '';
        if ($n === '.' || $n === '..') { return false; }
        $p = $this->__cur();
        return is_dir($p) && ($allowLinks || ($this->__flags & self::FOLLOW_SYMLINKS) === self::FOLLOW_SYMLINKS || !is_link($p));
    }
    public function getChildren() {
        // `new static`: a subclass (Symfony Finder's iterator) gets subclass
        // children, exactly like the native late-static getChildren.
        $child = new static($this->__cur(), $this->__flags);
        $name = $this->__names[$this->__pos];
        $child->__sub = $this->__sub === '' ? $name : $this->__sub . '/' . $name;
        return $child;
    }
    public function getSubPath() { return $this->__sub; }
    public function getSubPathname() {
        $name = $this->__names[$this->__pos];
        return $this->__sub === '' ? $name : $this->__sub . '/' . $name;
    }
}
class RecursiveIteratorIterator implements OuterIterator {
    const LEAVES_ONLY = 0; const SELF_FIRST = 1; const CHILD_FIRST = 2; const CATCH_GET_CHILD = 16;
    // Zend's recursive iterator (spl_recursive_it): a stack of sub-iterators and one state per level, moved one element at a time.
    // States: 0 = next, 1 = test, 2 = self, 3 = child, 4 = start.
    private $__its = null; private $__sts = []; private $__lv = 0;
    private $__mode = 0; private $__rfl = 0; private $__maxDepth = -1; private $__in = false;
    private $__hk = 0;                  // the hooks a subclass redefines: only those are called
    private static $__hks = [];
    public function __construct($iterator, $mode = self::LEAVES_ONLY, $flags = 0) { $this->__riiInit($iterator, $mode, $flags, 'RecursiveIteratorIterator'); }
    public function __riiInit($iterator, $mode, $flags, $base) {
        if (!is_object($iterator)) { throw new TypeError($base . '::__construct(): Argument #1 ($iterator) must be of type object, ' . get_debug_type($iterator) . ' given'); }
        if ($iterator instanceof IteratorAggregate) {
            $c = get_class($iterator); $iterator = $iterator->getIterator();
            if (!($iterator instanceof Traversable)) { throw new LogicException($c . '::getIterator() must return an object that implements Traversable'); }
        }
        if (!($iterator instanceof RecursiveIterator)) { throw new InvalidArgumentException('An instance of RecursiveIterator or IteratorAggregate creating it is required'); }
        $this->__its = [$iterator]; $this->__sts = [4]; $this->__lv = 0; $this->__mode = (int) $mode; $this->__rfl = (int) $flags; $this->__in = false;
        $c = static::class;
        if (!isset(self::$__hks[$c])) {
            $m = 0;
            foreach (['beginIteration', 'endIteration', 'callHasChildren', 'callGetChildren', 'beginChildren', 'endChildren', 'nextElement'] as $i => $n) {
                if ((new ReflectionMethod($c, $n))->class !== 'RecursiveIteratorIterator') { $m |= 1 << $i; }
            }
            self::$__hks[$c] = $m;
        }
        $this->__hk = self::$__hks[$c];
    }
    // Zend refuses every method call on an object whose constructor never ran (spl_recursive_it_get_method).
    public function __riiBad() { throw new Error('The ' . static::class . " instance wasn't initialized properly"); }
    public function __riiIt($l = null) {
        if ($this->__its === null) { $this->__riiBad(); }
        return $this->__its[$l ?? $this->__lv];
    }
    // spl_recursive_it_move_forward_ex
    public function __riiFwd() {
        $catch = $this->__rfl & 16; $hk = $this->__hk; $mode = $this->__mode;
        while (true) {
            $lv = $this->__lv; $it = $this->__its[$lv]; $st = $this->__sts[$lv]; $more = true;
            if ($st === 0) {
                if ($catch) { try { $it->next(); } catch (Throwable $e) {} } else { $it->next(); }
                $st = 4;
            }
            if ($st === 4) {
                if ($it->valid()) { $st = 1; $this->__sts[$lv] = 1; } else { $more = false; }
            }
            if ($more && $st === 1) {
                try { $has = ($hk & 4) ? $this->callHasChildren() : $it->hasChildren(); }
                catch (Throwable $e) { if (!$catch) { $this->__sts[$lv] = 0; throw $e; } $has = false; }
                if ($has) {
                    if ($this->__maxDepth === -1 || $this->__maxDepth > $lv) { $this->__sts[$lv] = $mode === 1 ? 2 : 3; continue; }
                    if ($mode === 0) { $this->__sts[$lv] = 0; continue; } // not a leaf and not entered: skipped
                }
                $this->__sts[$lv] = 0;
                if ($hk & 64) { if ($catch) { try { $this->nextElement(); } catch (Throwable $e) {} } else { $this->nextElement(); } }
                return;
            }
            if ($more && $st === 2) {
                if (($hk & 64) && $mode !== 0) { $this->nextElement(); }
                $this->__sts[$lv] = $mode === 1 ? 3 : 0;
                return;
            }
            if ($more && $st === 3) {
                try { $child = ($hk & 8) ? $this->callGetChildren() : $it->getChildren(); }
                catch (Throwable $e) { if (!$catch) { throw $e; } $this->__sts[$lv] = 0; continue; }
                if (!($child instanceof RecursiveIterator)) { throw new UnexpectedValueException('Objects returned by RecursiveIterator::getChildren() must implement RecursiveIterator'); }
                $this->__sts[$lv] = $mode === 2 ? 2 : 0;
                $lv++; $this->__its[$lv] = $child; $this->__sts[$lv] = 4; $this->__lv = $lv;
                $child->rewind();
                if ($hk & 16) { if ($catch) { try { $this->beginChildren(); } catch (Throwable $e) {} } else { $this->beginChildren(); } }
                continue;
            }
            // this level has no more elements
            if ($lv === 0) { return; }
            if ($hk & 32) { if ($catch) { try { $this->endChildren(); } catch (Throwable $e) {} } else { $this->endChildren(); } }
            if ($this->__lv > 0) { $l = $this->__lv; unset($this->__its[$l], $this->__sts[$l]); $this->__lv = $l - 1; }
        }
    }
    public function rewind(): void {
        if ($this->__its === null) { throw new Error('Object is not initialized'); }
        while ($this->__lv > 0) {
            $l = $this->__lv; unset($this->__its[$l], $this->__sts[$l]); $this->__lv = $l - 1;
            if ($this->__hk & 32) { $this->endChildren(); }
        }
        $this->__sts = [4];
        $this->__its[0]->rewind();
        if (($this->__hk & 1) && !$this->__in) { $this->beginIteration(); }
        $this->__in = true;
        $this->__riiFwd();
    }
    public function valid(): bool {
        if ($this->__its === null) { $this->__riiBad(); }
        for ($l = $this->__lv; $l >= 0; $l--) { if ($this->__its[$l]->valid()) { return true; } }
        if (($this->__hk & 2) && $this->__in) { $this->endIteration(); }
        $this->__in = false;
        return false;
    }
    public function next(): void { $this->__riiIt(); $this->__riiFwd(); }
    public function key(): mixed { return $this->__riiIt()->key(); }
    public function current(): mixed { return $this->__riiIt()->current(); }
    public function getDepth() { if ($this->__its === null) { $this->__riiBad(); } return $this->__lv; }
    public function getSubIterator($level = null) {
        if ($level === null) { $level = $this->__lv; } elseif ($level < 0 || $level > $this->__lv) { return null; }
        return $this->__riiIt($level);
    }
    public function getInnerIterator() { return $this->__riiIt(); }
    public function beginIteration() {}
    public function endIteration() {}
    public function callHasChildren() { return $this->__riiIt()->hasChildren(); }
    public function callGetChildren() { return $this->__riiIt()->getChildren(); }
    public function beginChildren() {}
    public function endChildren() {}
    public function nextElement() {}
    public function setMaxDepth($maxDepth = -1) {
        if ($maxDepth < -1) { throw new ValueError('RecursiveIteratorIterator::setMaxDepth(): Argument #1 ($maxDepth) must be greater than or equal to -1'); }
        $this->__maxDepth = (int) $maxDepth;
    }
    public function getMaxDepth() { if ($this->__its === null) { $this->__riiBad(); } return $this->__maxDepth === -1 ? false : $this->__maxDepth; }
    // An unknown method goes to the sub-iterator of the current level (spl_recursive_it_get_method).
    public function __call($name, $args) {
        $in = $this->__riiIt();
        if (!method_exists($in, $name) && !is_callable([$in, $name])) {
            $e = new Error('Call to undefined method ' . static::class . '::' . $name . '()');
            $ls = explode("\n", $e->getTraceAsString()); array_shift($ls);
            foreach ($ls as $i => $l) { $ls[$i] = '#' . $i . substr($l, strpos($l, ' ')); }
            __spl_ht($e, "\0Error\0trace", array_slice($e->getTrace(), 1)); __spl_ht($e, "\0Error\0traceString", implode("\n", $ls)); throw $e;
        }
        return $in->$name(...$args);
    }
}
// `RecursiveTreeIterator`: the recursive iterator over a RecursiveCachingIterator (its hasNext() draws the tree).
class RecursiveTreeIterator extends RecursiveIteratorIterator {
    const BYPASS_CURRENT = 4; const BYPASS_KEY = 8;
    const PREFIX_LEFT = 0; const PREFIX_MID_HAS_NEXT = 1; const PREFIX_MID_LAST = 2; const PREFIX_END_HAS_NEXT = 3; const PREFIX_END_LAST = 4; const PREFIX_RIGHT = 5;
    private $__tfl = 8; private $__pre = ['', '| ', '  ', '|-', '\\-', '']; private $__post = '';
    public function __construct($iterator, int $flags = self::BYPASS_KEY, int $cachingIteratorFlags = CachingIterator::CATCH_GET_CHILD, int $mode = self::SELF_FIRST) {
        if ($iterator instanceof IteratorAggregate) {
            $c = get_class($iterator); $iterator = $iterator->getIterator();
            if (!($iterator instanceof Traversable)) { throw new LogicException($c . '::getIterator() must return an object that implements Traversable'); }
        }
        $this->__tfl = $flags;
        $this->__riiInit(new RecursiveCachingIterator($iterator, $cachingIteratorFlags), $mode, $flags, 'RecursiveTreeIterator');
    }
    public function getPrefix() {
        $n = $this->getDepth(); $p = $this->__pre; $s = $p[0];
        for ($l = 0; $l < $n; $l++) { $s .= $this->__riiIt($l)->hasNext() ? $p[1] : $p[2]; }
        return $s . ($this->__riiIt($n)->hasNext() ? $p[3] : $p[4]) . $p[5];
    }
    public function getEntry() { $d = $this->__riiIt()->current(); return is_array($d) ? 'Array' : (string) $d; }
    public function getPostfix() { $this->__riiIt(); return $this->__post; }
    public function current(): mixed {
        if ($this->__tfl & 4) { return $this->__riiIt()->current(); }
        $e = $this->getEntry();
        return $this->getPrefix() . $e . $this->__post;
    }
    public function key(): mixed {
        $k = $this->__riiIt()->key();
        if ($this->__tfl & 8) { return $k; }
        return $this->getPrefix() . $k . $this->__post;
    }
    public function setPrefixPart(int $part, string $value) {
        if ($part < 0 || $part > 5) { throw new ValueError('RecursiveTreeIterator::setPrefixPart(): Argument #1 ($part) must be a RecursiveTreeIterator::PREFIX_* constant'); }
        $this->__pre[$part] = $value;
    }
    public function setPostfix(string $postfix) { $this->__post = $postfix; }
}
// SplDoublyLinkedList family (Composer's dependency solver: SplQueue work
// queues, RuleWatchChain extends the list and removes mid-iteration). Backed by
// a plain array kept dense via array_splice; the iteration cursor is a plain
// index that runs bottom-up (FIFO) or top-down (LIFO). Offsets index from the
// iteration head: $stack[0] is the most recently pushed element (oracle).
// zend_parse_arg_long for the prelude classes (S-195 lot 74): the int a parameter declared int receives. $d is the
// Deprecated the METHOD must raise itself (__deprecated_from_caller reports at the caller of the function that calls it).
function __spl_int($fn, $n, $name, $v, &$d, $type = 'int') {
    $d = null;
    if (is_int($v)) { return $v; }
    if ($v === null) { $d = "$fn(): Passing null to parameter #$n (\$$name) of type int is deprecated"; return 0; }
    if (is_bool($v)) { return (int) $v; }
    $s = is_string($v);
    $f = $s && is_numeric($v) ? $v + 0 : $v;
    if (is_int($f)) { return $f; }
    if (is_float($f) && is_finite($f) && $f >= -9.2233720368547758E18 && $f < 9.2233720368547758E18) {
        if ($f != (int) $f) { $d = 'Implicit conversion from float' . ($s ? '-string "' . $v . '"' : ' ' . var_export($f, true)) . ' to int loses precision'; }
        return (int) $f;
    }
    throw new TypeError("$fn(): Argument #$n (\$$name) must be of type $type, " . get_debug_type($v) . ' given');
}
class SplDoublyLinkedList implements Iterator, Countable, ArrayAccess {
    const IT_MODE_LIFO = 2;
    const IT_MODE_FIFO = 0;
    const IT_MODE_DELETE = 1;
    const IT_MODE_KEEP = 0;
    private $__items = [];
    private $__pos = 0;
    private $__dir = null;  // the direction the running iteration was started in (fixed at rewind)
    private $__mode = null; // the flags of spl_dllist.c: LIFO 2, DELETE 1, and 4 = frozen direction (SplQueue 4, SplStack 6)
    private function __dlF() { return $this->__mode ?? ($this->__mode = $this instanceof SplStack ? 6 : ($this instanceof SplQueue ? 4 : 0)); }
    private function __lifo() { return ($this->__dlF() & 2) === 2; }
    private function __real($i, $method) {
        $n = count($this->__items);
        $r = $this->__lifo() ? $n - 1 - $i : $i;
        if ($i < 0 || $r < 0 || $r >= $n) {
            throw new OutOfRangeException("SplDoublyLinkedList::$method(): Argument #1 (\$index) is out of range");
        }
        return $r;
    }
    public function push($value) { $this->__items[] = $value; }
    public function pop() {
        if (count($this->__items) === 0) { throw new RuntimeException("Can't pop from an empty datastructure"); }
        return array_pop($this->__items);
    }
    public function shift() {
        if (count($this->__items) === 0) { throw new RuntimeException("Can't shift from an empty datastructure"); }
        return array_shift($this->__items);
    }
    public function unshift($value) { array_unshift($this->__items, $value); }
    public function top() {
        if (count($this->__items) === 0) { throw new RuntimeException("Can't peek at an empty datastructure"); }
        return $this->__items[count($this->__items) - 1];
    }
    public function bottom() {
        if (count($this->__items) === 0) { throw new RuntimeException("Can't peek at an empty datastructure"); }
        return $this->__items[0];
    }
    public function isEmpty() { return count($this->__items) === 0; }
    public function count(): int { return count($this->__items); }
    public function setIteratorMode($mode) {
        $mode = __spl_int('SplDoublyLinkedList::setIteratorMode', 1, 'mode', $mode, $d); if ($d) { __deprecated_from_caller($d); }
        $f = $this->__dlF();
        if (($f & 4) && ($f & 2) !== ($mode & 2)) { throw new RuntimeException("Iterators' LIFO/FIFO modes for SplStack/SplQueue objects are frozen"); }
        return $this->__mode = ($mode & 3) | ($f & 4);
    }
    public function getIteratorMode() { return $this->__dlF(); }
    public function toArray() { return $this->__items; }
    public function rewind(): void { $this->__dir = $this->__lifo(); $this->__pos = $this->__dir ? count($this->__items) - 1 : 0; }
    public function valid(): bool { return $this->__pos >= 0 && $this->__pos < count($this->__items); }
    public function current(): mixed { return $this->valid() ? $this->__items[$this->__pos] : null; }
    public function key(): mixed { return $this->__pos; }
    public function next(): void {
        if ($this->__dir ?? $this->__lifo()) {
            if (($this->__mode & self::IT_MODE_DELETE) === self::IT_MODE_DELETE && $this->valid()) { $this->pop(); }
            $this->__pos--;
        } else {
            if (($this->__mode & self::IT_MODE_DELETE) === self::IT_MODE_DELETE && $this->valid()) {
                $this->shift();
            } else {
                $this->__pos++;
            }
        }
    }
    public function prev(): void { if ($this->__dir ?? $this->__lifo()) { $this->__pos++; } else { $this->__pos--; } }
    public function offsetExists($index): bool {
        $i = __spl_int('SplDoublyLinkedList::offsetExists', 1, 'index', $index, $d); if ($d) { __deprecated_from_caller($d); }
        return $i >= 0 && $i < count($this->__items);
    }
    public function offsetGet($index): mixed {
        $i = __spl_int('SplDoublyLinkedList::offsetGet', 1, 'index', $index, $d); if ($d) { __deprecated_from_caller($d); }
        return $this->__items[$this->__real($i, "offsetGet")];
    }
    public function offsetSet($index, $value): void {
        if ($index === null) { $this->__items[] = $value; return; }
        $i = __spl_int('SplDoublyLinkedList::offsetSet', 1, 'index', $index, $d, '?int'); if ($d) { __deprecated_from_caller($d); }
        $this->__items[$this->__real($i, "offsetSet")] = $value;
    }
    public function offsetUnset($index): void {
        $i = __spl_int('SplDoublyLinkedList::offsetUnset', 1, 'index', $index, $d); if ($d) { __deprecated_from_caller($d); }
        array_splice($this->__items, $this->__real($i, "offsetUnset"), 1);
    }
    public function add($index, $value) {
        $i = __spl_int('SplDoublyLinkedList::add', 1, 'index', $index, $d); if ($d) { __deprecated_from_caller($d); }
        if ($i < 0 || $i > count($this->__items)) {
            throw new OutOfRangeException("SplDoublyLinkedList::add(): Argument #1 (\$index) is out of range");
        }
        array_splice($this->__items, $i, 0, [$value]);
    }
    // spl_dllist.c: "i:<flags>;" then ":<element>" per element; __serialize is [flags, elements, members].
    public function serialize() { $s = 'i:' . $this->__dlF() . ';'; $it = $this->__items; foreach ($it as $v) { $s .= ':' . serialize($v); } return $s; }
    public function unserialize($data) {
        $data = (string) $data; $n = strlen($data); if ($n === 0) { return; }
        $r = __unser_at($data, 0);
        if ($r === null || !is_int($r[0])) { throw new UnexpectedValueException("Error at offset 0 of $n bytes"); }
        $this->__mode = $r[0]; $p = $r[1]; $this->__items = [];
        while ($p < $n && $data[$p] === ':') {
            $r = __unser_at($data, $p + 1);
            if ($r === null) { throw new UnexpectedValueException('Error at offset ' . ($p + 1) . " of $n bytes"); }
            $this->__items[] = $r[0]; $p = $r[1];
        }
        if ($p !== $n) { throw new UnexpectedValueException("Error at offset $p of $n bytes"); }
    }
    public function __serialize() { return [$this->__dlF(), $this->__items, __spl_members($this)]; }
    public function __unserialize(array $data) {
        $f = $data[0] ?? null; $e = $data[1] ?? null; $m = $data[2] ?? null;
        if (!is_int($f) || !is_array($e) || !is_array($m)) { throw new UnexpectedValueException('Incomplete or ill-typed serialization data'); }
        $this->__mode = $f;
        foreach ($e as $v) { $this->__items[] = $v; }
        foreach (__spl_members($this, $m) as $k => $v) { $this->$k = $v; }
    }
    public function __debugInfo() {
        $r = __spl_members($this);
        $r["\0SplDoublyLinkedList\0flags"] = $this->__dlF(); $r["\0SplDoublyLinkedList\0dllist"] = $this->__items;
        return $r;
    }
}
class SplQueue extends SplDoublyLinkedList {
    public function enqueue($value) { $this->push($value); }
    public function dequeue() { return $this->shift(); }
}
class SplStack extends SplDoublyLinkedList {
}
// `SplPriorityQueue`: a max-heap keyed by an arbitrary $priority (Symfony's
// DecoratorServicePass inserts [$priority, --$seq] array priorities). The
// sift order replicates spl_heap.c exactly so equal-priority extraction
// matches PHP byte-for-byte. Iteration is destructive, as in ext/spl.
class SplPriorityQueue implements Iterator, Countable {
    const EXTR_BOTH = 3;
    const EXTR_PRIORITY = 2;
    const EXTR_DATA = 1;
    private $__h = [];  // binary heap of [data, priority]
    private $__flags = self::EXTR_DATA;
    private $__bad = false;   // spl_heap.c SPL_HEAP_CORRUPTED: a compare() threw in the middle of a sift
    private $__lock = false;  // SPL_HEAP_WRITE_LOCKED: a sift is running
    private function __pqOk($w) {
        if ($this->__bad) { throw new RuntimeException('Heap is corrupted, heap properties are no longer ensured.'); }
        if ($w && $this->__lock) { throw new RuntimeException('Heap cannot be changed when it is already being modified.'); }
    }
    public function compare($priority1, $priority2) {
        return $priority1 <=> $priority2;
    }
    // spl_ptr_heap_insert: sift up while the parent compares strictly smaller.
    public function insert($value, $priority) {
        $this->__pqOk(true);
        $node = [$value, $priority];
        $i = count($this->__h);
        $this->__lock = true;
        try {
            while ($i > 0) {
                $p = ($i - 1) >> 1;
                if ($this->compare($this->__h[$p][1], $priority) < 0) {
                    $this->__h[$i] = $this->__h[$p];
                    $i = $p;
                } else {
                    break;
                }
            }
        } catch (Throwable $e) {
            $this->__h[$i] = $node; $this->__bad = true; $this->__lock = false;
            throw $e;
        }
        $this->__lock = false;
        $this->__h[$i] = $node;
        return true;
    }
    public function extract() {
        $this->__pqOk(true);
        if (!$this->__h) { throw new RuntimeException("Can't extract from an empty heap"); }
        $top = $this->__shape($this->__h[0]);
        $this->__deleteTop();
        return $top;
    }
    public function top() {
        $this->__pqOk(false);
        if (!$this->__h) { throw new RuntimeException("Can't peek at an empty heap"); }
        return $this->__shape($this->__h[0]);
    }
    // spl_ptr_heap_delete_top: move the last leaf to the root and sift down,
    // preferring the left child on compare ties.
    private function __deleteTop() {
        $last = array_pop($this->__h);
        $n = count($this->__h);
        if ($n === 0) { return; }
        $i = 0;
        $this->__lock = true;
        try {
            while (true) {
                $j = 2 * $i + 1;
                if ($j >= $n) { break; }
                if ($j + 1 < $n && $this->compare($this->__h[$j + 1][1], $this->__h[$j][1]) > 0) { $j += 1; }
                if ($this->compare($last[1], $this->__h[$j][1]) >= 0) { break; }
                $this->__h[$i] = $this->__h[$j];
                $i = $j;
            }
        } catch (Throwable $e) {
            $this->__h[$i] = $last; $this->__bad = true; $this->__lock = false;
            throw $e;
        }
        $this->__lock = false;
        $this->__h[$i] = $last;
    }
    private function __shape($node) {
        if ($this->__flags === self::EXTR_BOTH) {
            return ['data' => $node[0], 'priority' => $node[1]];
        }
        return $this->__flags === self::EXTR_PRIORITY ? $node[1] : $node[0];
    }
    public function setExtractFlags($flags) {
        if (($flags & self::EXTR_BOTH) === 0) {
            throw new RuntimeException('Must specify at least one extract flag');
        }
        $this->__flags = $flags & self::EXTR_BOTH;
    }
    public function getExtractFlags() { return $this->__flags; }
    public function count(): int { return count($this->__h); }
    public function isEmpty() { return !$this->__h; }
    public function isCorrupted() { return $this->__bad; }
    public function recoverFromCorruption() { $this->__bad = false; return true; }
    // Destructive iteration: next() drops the current top; key() is the
    // remaining count - 1 (counts down to 0); a drained queue reports
    // current() NULL / key() -1 with no error (oracle-pinned).
    public function rewind(): void {}
    public function valid(): bool { return (bool) $this->__h; }
    public function current() { return $this->__h ? $this->__shape($this->__h[0]) : null; }
    public function key() { return count($this->__h) - 1; }
    public function next(): void { $this->__pqOk(true); if ($this->__h) { $this->__deleteTop(); } }
    private function __pqEl() { $r = []; foreach ($this->__h as $n) { $r[] = ['data' => $n[0], 'priority' => $n[1]]; } return $r; }
    // spl_heap.c: [members, ['flags' => extract flags, 'heap_elements' => [['data' =>, 'priority' =>], ...]]]
    public function __serialize() {
        if ($this->__lock) { throw new RuntimeException('Cannot serialize heap while it is being modified.'); }
        $this->__pqOk(false);
        return [__spl_members($this), ['flags' => $this->__flags, 'heap_elements' => $this->__pqEl()]];
    }
    public function __unserialize(array $data) {
        if ($this->__lock) { throw new RuntimeException('Heap cannot be changed when it is already being modified.'); }
        $m = $data[0] ?? null; $s = $data[1] ?? null;
        $f = is_array($s) ? ($s['flags'] ?? null) : null; $e = is_array($s) ? ($s['heap_elements'] ?? null) : null;
        $ok = count($data) === 2 && is_array($m) && is_int($f) && is_array($e) && ($f & 3) !== 0;
        if ($ok) { foreach ($e as $n) { if (!is_array($n) || !array_key_exists('data', $n) || !array_key_exists('priority', $n)) { $ok = false; break; } } }
        if (!$ok) { throw new Exception('Invalid serialization data for ' . get_class($this) . ' object'); }
        foreach (__spl_members($this, $m) as $k => $v) { $this->$k = $v; }
        $this->__flags = $f & 3;
        foreach ($e as $n) { $this->insert($n['data'], $n['priority']); }
    }
    public function __debugInfo() {
        $r = __spl_members($this);
        $r["\0SplPriorityQueue\0flags"] = $this->__flags; $r["\0SplPriorityQueue\0isCorrupted"] = $this->__bad; $r["\0SplPriorityQueue\0heap"] = $this->__pqEl();
        return $r;
    }
}
class SplObjectStorage implements Countable, Iterator, ArrayAccess {
    private $__objs = [];  // key => object (strong ref, as ext/spl); the key is spl_object_id, or getHash() when a subclass overrides it
    private $__data = [];  // key => attached info
    private $__pos = 0;
    private $__ids = null; // iteration snapshot (rewind); null: never rewound, the position is the first element
    private $__gh = null;  // false: getHash() is the built-in one (spl_object_storage: fptr_get_hash)
    private static $__ghc = [];
    private function __sosK($object) {
        if ($this->__gh === null) {
            $c = get_class($this);
            $this->__gh = self::$__ghc[$c] ??= ($c !== 'SplObjectStorage' && (new ReflectionMethod($this, 'getHash'))->getDeclaringClass()->name !== 'SplObjectStorage');
        }
        if (!$this->__gh) { return spl_object_id($object); }
        $h = $this->getHash($object);
        if (!is_string($h)) { throw new TypeError(get_class($this) . '::getHash(): Return value must be of type string, ' . get_debug_type($h) . ' returned'); }
        return $h;
    }
    private function __attach($object, $info) {
        if ($this->__gh === false) { $id = spl_object_id($object); $this->__objs[$id] = $object; $this->__data[$id] = $info; return; }
        $id = $this->__sosK($object);
        if (!isset($this->__objs[$id])) { $this->__objs[$id] = $object; }
        $this->__data[$id] = $info;
    }
    public function attach($object, $info = null) {
        __deprecated_from_caller('Method SplObjectStorage::attach() is deprecated since 8.5, use method SplObjectStorage::offsetSet() instead');
        if (!is_object($object)) { throw new TypeError('SplObjectStorage::attach(): Argument #1 ($object) must be of type object, ' . get_debug_type($object) . ' given'); }
        $this->__attach($object, $info);
    }
    public function detach($object) {
        __deprecated_from_caller('Method SplObjectStorage::detach() is deprecated since 8.5, use method SplObjectStorage::offsetUnset() instead');
        if (!is_object($object)) { throw new TypeError('SplObjectStorage::detach(): Argument #1 ($object) must be of type object, ' . get_debug_type($object) . ' given'); }
        $id = $this->__gh === false ? spl_object_id($object) : $this->__sosK($object);
        unset($this->__objs[$id], $this->__data[$id]);
    }
    public function contains($object) {
        __deprecated_from_caller('Method SplObjectStorage::contains() is deprecated since 8.5, use method SplObjectStorage::offsetExists() instead');
        if (!is_object($object)) { throw new TypeError('SplObjectStorage::contains(): Argument #1 ($object) must be of type object, ' . get_debug_type($object) . ' given'); }
        return isset($this->__objs[$this->__gh === false ? spl_object_id($object) : $this->__sosK($object)]);
    }
    public function addAll($storage) {
        foreach ($storage->__objs as $id => $obj) { $this->__attach($obj, $storage->__data[$id]); }
        return $this->count();
    }
    public function removeAll($storage) {
        foreach ($storage->__objs as $obj) {
            $id = $this->__gh === false ? spl_object_id($obj) : $this->__sosK($obj);
            unset($this->__objs[$id], $this->__data[$id]);
        }
        return $this->count();
    }
    public function removeAllExcept($storage) {
        foreach ($this->__objs as $id => $obj) {
            if (!isset($storage->__objs[$storage->__gh === false ? spl_object_id($obj) : $storage->__sosK($obj)])) {
                unset($this->__objs[$id], $this->__data[$id]);
            }
        }
        return $this->count();
    }
    public function getHash($object) { return spl_object_hash($object); }
    public function count($mode = COUNT_NORMAL) { return count($this->__objs); }
    public function rewind() { $this->__ids = array_keys($this->__objs); $this->__pos = 0; }
    private function __sosR() { $this->__ids = array_keys($this->__objs); return isset($this->__ids[$this->__pos]); }
    public function valid() { return (isset($this->__ids[$this->__pos]) && isset($this->__objs[$this->__ids[$this->__pos]])) || ($this->__ids === null && $this->__sosR()); }
    public function key() { return $this->__pos; }
    public function current() {
        if (isset($this->__ids[$this->__pos]) && isset($this->__objs[$this->__ids[$this->__pos]])) { return $this->__objs[$this->__ids[$this->__pos]]; }
        if ($this->__ids === null && $this->__sosR()) { return $this->__objs[$this->__ids[$this->__pos]]; }
        throw new RuntimeException('Called current() on invalid iterator');
    }
    public function next() { $this->__pos++; }
    public function seek($offset) {
        $o = __spl_int('SplObjectStorage::seek', 1, 'offset', $offset, $d); if ($d) { __deprecated_from_caller($d); }
        if ($o < 0 || $o >= count($this->__objs)) { throw new OutOfBoundsException("Seek position $o is out of range"); }
        $this->__ids = array_keys($this->__objs); $this->__pos = $o;
    }
    public function getInfo() {
        if (!$this->valid()) { return null; }
        return $this->__data[$this->__ids[$this->__pos]];
    }
    public function setInfo($info) {
        if ($this->valid()) { $this->__data[$this->__ids[$this->__pos]] = $info; }
    }
    public function offsetExists(object $object) {
        return isset($this->__objs[$this->__gh === false ? spl_object_id($object) : $this->__sosK($object)]);
    }
    public function offsetSet(object $object, $info = null) {
        $this->__attach($object, $info);
    }
    public function offsetUnset(object $object) {
        $id = $this->__gh === false ? spl_object_id($object) : $this->__sosK($object);
        unset($this->__objs[$id], $this->__data[$id]);
    }
    public function offsetGet(object $object) {
        $id = $this->__gh === false ? spl_object_id($object) : $this->__sosK($object);
        if (!isset($this->__objs[$id])) {
            throw new UnexpectedValueException('Object not found');
        }
        return $this->__data[$id];
    }
    // spl_observer.c: "x:i:<n>;" then "<object>,<info>;" per element, then "m:<members>"; __serialize is [[object, info, ...], members].
    public function serialize() {
        $objs = $this->__objs; $inf = $this->__data;
        $s = 'x:i:' . count($objs) . ';';
        foreach ($objs as $id => $obj) { $s .= serialize($obj) . ',' . serialize($inf[$id]) . ';'; }
        return $s . 'm:' . serialize(__spl_members($this));
    }
    private static function __sosE($p, $n) { throw new UnexpectedValueException("Error at offset $p of $n bytes"); }
    public function unserialize($data) {
        $data = (string) $data; $n = strlen($data); if ($n === 0) { return; }
        if (substr($data, 0, 2) !== 'x:') { self::__sosE($data[0] === 'x' ? 1 : 0, $n); }
        $r = __unser_at($data, 2);
        if ($r === null || !is_int($r[0]) || $r[0] < 0) { self::__sosE(2, $n); }
        $c = $r[0]; $p = $r[1] - 1;
        while ($c-- > 0) {
            if (($data[$p] ?? '') !== ';') { self::__sosE($p, $n); }
            $p++;
            $t = $data[$p] ?? '';
            if ($t !== 'O' && $t !== 'C' && $t !== 'r') { self::__sosE($p, $n); }
            $r = __unser_at($data, $p);
            if ($r === null) { self::__sosE($p, $n); }
            $obj = $r[0]; $p = $r[1]; $inf = null;
            if (($data[$p] ?? '') === ',') {
                $r = __unser_at($data, $p + 1);
                if ($r === null) { self::__sosE($p + 1, $n); }
                $inf = $r[0]; $p = $r[1];
            }
            if (!is_object($obj)) { self::__sosE($p, $n); }
            $this->__attach($obj, $inf);
        }
        if (($data[$p] ?? '') !== ';') { self::__sosE($p, $n); }
        $p++;
        if (substr($data, $p, 2) !== 'm:') { self::__sosE($p + ((($data[$p] ?? '') === 'm') ? 1 : 0), $n); }
        $r = __unser_at($data, $p + 2);
        if ($r === null || !is_array($r[0])) { self::__sosE($r === null ? $p + 2 : $r[1], $n); }
        foreach (__spl_members($this, $r[0]) as $k => $v) { $this->$k = $v; }
    }
    public function __serialize() {
        $l = [];
        foreach ($this->__objs as $id => $obj) { $l[] = $obj; $l[] = $this->__data[$id]; }
        return [$l, __spl_members($this)];
    }
    public function __unserialize(array $data) {
        $s = $data[0] ?? null; $m = $data[1] ?? null;
        if (count($data) !== 2 || !is_array($s) || !is_array($m)) { throw new UnexpectedValueException('Incomplete or ill-typed serialization data'); }
        if (count($s) % 2 !== 0) { throw new UnexpectedValueException('Odd number of elements'); }
        $s = array_values($s);
        for ($i = 0, $n = count($s); $i < $n; $i += 2) {
            if (!is_object($s[$i])) { throw new UnexpectedValueException('Non-object key'); }
            $this->__attach($s[$i], $s[$i + 1]);
        }
        foreach (__spl_members($this, $m) as $k => $v) { $this->$k = $v; }
    }
    public function __debugInfo() {
        $r = __spl_members($this); $l = [];
        foreach ($this->__objs as $id => $obj) { $l[] = ['obj' => $obj, 'inf' => $this->__data[$id]]; }
        $r["\0SplObjectStorage\0storage"] = $l;
        return $r;
    }
}
// An object given as the backing array of ArrayObject/ArrayIterator (spl_array_set_array): the classes with their own
// property table ("overloaded") and the enums are refused; another ArrayObject/ArrayIterator is always accepted.
function __spl_array_backing($o, $class) {
    if ($o instanceof ArrayObject || $o instanceof ArrayIterator) { return; }
    foreach (['SensitiveParameterValue', 'DateTime', 'DateTimeImmutable', 'DateTimeZone', 'DateInterval', 'DatePeriod', 'SplFixedArray', 'WeakMap', 'BcMath\\Number', 'SimpleXMLElement'] as $c) {
        if ($o instanceof $c) { throw new InvalidArgumentException('Overloaded object of type ' . get_class($o) . ' is not compatible with ' . $class); }
    }
    if ($o instanceof UnitEnum) { throw new InvalidArgumentException('Enums are not compatible with ' . $class); }
}
// (S-195 lot 75) An ArrayObject / ArrayIterator built on an object reads and writes that object's property table
// (spl_array_get_hash_table): through a chain of ArrayObjects, down to the array or the plain object at its end.
function __spl_ht_of($o, $skip = false) {
    $t = null;
    while ($o instanceof ArrayObject || $o instanceof ArrayIterator) {
        $n = $o->__splBack();
        if (is_array($n)) { return $n; }
        if ($n === $o) { $t = __spl_members($o); break; } // built on itself: its own property table
        $o = $n;
    }
    $t ??= (array) $o;
    if ($skip) { foreach ($t as $k => $_) { if (is_string($k) && $k !== '' && $k[0] === "\0") { unset($t[$k]); } } }
    return $t;
}
function __spl_ht_put($o, $key, $value, $append) {
    while ($o instanceof ArrayObject || $o instanceof ArrayIterator) { $n = $o->__splBack(); if (is_array($n)) { $o->__splPut($append ? 1 : 0, $key, $value); return; } if ($n === $o) { break; } $o = $n; }
    if ($append) { throw new Error('Cannot append properties to objects, use ' . 'ArrayObject::offsetSet() instead'); }
    __spl_ht($o, (string) $key, $value);
}
function __spl_ht_del($o, $key) {
    while ($o instanceof ArrayObject || $o instanceof ArrayIterator) { $n = $o->__splBack(); if (is_array($n)) { $o->__splPut(2, $key, null); return; } if ($n === $o) { break; } $o = $n; }
    __spl_ht($o, (string) $key);
}
// (lot 99) A sort through an ArrayObject / ArrayIterator lands at the end of its chain: the array there is replaced by the
// sorted one, a property table takes its order.
function __spl_ht_sorted($o, $t) {
    while ($o instanceof ArrayObject || $o instanceof ArrayIterator) { $n = $o->__splBack(); if (is_array($n)) { $n = null; $o->__splPut(3, null, $t); return; } if ($n === $o) { break; } $o = $n; }
    __spl_ht($o, array_keys($t));
}
// spl_array's offset: int and string as they are, null / bool / float converted, anything else refused ($verb 2 = unset).
function __spl_key($key, $cls, $verb, &$d) {
    $d = null;
    if (is_int($key) || is_string($key)) { return $key; }
    if ($key === null) { $d = 'Using null as an array offset is deprecated, use an empty string instead'; return ''; }
    if (is_bool($key)) { return (int) $key; }
    if (is_float($key) && is_finite($key)) { if ($key != (int) $key) { $d = 'Implicit conversion from float ' . var_export($key, true) . ' to int loses precision'; } return (int) $key; }
    throw new TypeError(($verb === 2 ? 'Cannot unset offset of type ' : 'Cannot access offset of type ') . get_debug_type($key) . ' on ' . $cls);
}
class ArrayIterator implements SeekableIterator, ArrayAccess, Countable {
    const STD_PROP_LIST = 1; const ARRAY_AS_PROPS = 2;
    private $__storage = [];
    private $__keys = [];
    private $__pos = 0;
    private $__o = null; private $__w = false; private $__lock = false; // (lot 99) $__o: the object behind, true for this one itself
    private $__flags = 0;
    // (lot 98) The methods of PHP in PHP's order, then the engine's own, which reflection does not show.
    public function __construct($array = [], $flags = 0) {
        if (is_object($array)) {
            __deprecated_from_caller('ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants'); __spl_array_backing($array, get_class($this));
            $this->__o = $array === $this ? true : $array; $this->__w = true;
        } else { $this->__storage = (array) $array; }
        $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage);
        // Built on an ArrayObject / ArrayIterator without flags of its own: it takes theirs.
        $this->__flags = func_num_args() < 2 && ($array instanceof ArrayObject || $array instanceof ArrayIterator) ? $array->getFlags() : self::__cfl($flags);
    }
    // (lot 94) Called by name it answers for the key, a null value included; `isset($o[$k])` wants one that is not null.
    public function offsetExists($key) {
        $dim = __dim_isset();
        if ($dim || (!is_int($key) && !is_string($key))) {
            $set = $this->__o !== null ? isset(__spl_ht_of($this)[$key]) : isset($this->__storage[$key]);
            if ($dim || $set) { return $set; }
            $d = null; $key = is_resource($key) ? (int) $key : __spl_key($key, 'ArrayIterator', 1, $d);
        }
        return array_key_exists($key, $this->__o !== null ? __spl_ht_of($this) : $this->__storage);
    }
    public function offsetGet($key) {
        if (is_int($key) || is_string($key)) { $v = $this->__storage[$key] ?? null; if ($v !== null) { return $v; } $k = $key; }
        else { $d = null; $k = __spl_key($key, 'ArrayIterator', 0, $d); if ($d !== null) { __deprecated_from_caller($d); } }
        $t = $this->__o !== null ? __spl_ht_of($this) : $this->__storage;
        if (array_key_exists($k, $t)) { return $t[$k]; }
        __warning_from_caller('Undefined array key ' . (is_int(array_key_first([$k => 0])) ? $k : '"' . $k . '"'));
        return null;
    }
    public function offsetSet($key, $value) {
        if ($this->__w) { $this->__aiW(); $d = null; __spl_ht_put($this, $key === null ? null : __spl_key($key, 'ArrayIterator', 0, $d), $value, $key === null); return; }
        if ($key === null) { $this->__storage[] = $value; return; }
        try { $this->__storage[$key] = $value; } catch (TypeError $e) { throw new TypeError('Cannot access offset of type ' . get_debug_type($key) . ' on ArrayIterator'); }
    }
    public function offsetUnset($key) {
        if ($this->__w) { $this->__aiW(); $d = null; __spl_ht_del($this, __spl_key($key, 'ArrayIterator', 2, $d)); self::__aiGone($key); return; }
        try { unset($this->__storage[$key]); } catch (TypeError $e) { throw new TypeError('Cannot unset offset of type ' . get_debug_type($key) . ' on ArrayIterator'); }
        self::__aiGone($key);
    }
    public function append($value) { if ($this->__w) { $this->__aiW(); __spl_ht_put($this, null, $value, true); return; } $this->__storage[] = $value; }
    public function getArrayCopy() { return $this->__o !== null ? __spl_ht_of($this) : $this->__storage; }
    public function count() { return $this->__o !== null ? count(__spl_ht_of($this, true)) : count($this->__storage); }
    public function getFlags() { return $this->__flags; }
    public function setFlags(...$a) { $a = self::__n('setFlags', $a, 1, 1); $this->__flags = self::__fl('setFlags', $a); }
    // (S-195 lot 72) the sort family, the flags: they were "Call to undefined method".
    public function asort(...$a) { if (__fn_off('asort')) { throw new Error('Cannot call method asort when function asort is disabled'); } $a = self::__n('asort', $a, 0, 1); $r = $this->__aiSort('asort', self::__fl('asort', $a)); $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage); return $r; }
    public function ksort(...$a) { if (__fn_off('ksort')) { throw new Error('Cannot call method ksort when function ksort is disabled'); } $a = self::__n('ksort', $a, 0, 1); $r = $this->__aiSort('ksort', self::__fl('ksort', $a)); $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage); return $r; }
    public function uasort(...$a) { if (__fn_off('uasort')) { throw new Error('Cannot call method uasort when function uasort is disabled'); } $a = self::__n('uasort', $a, 1, 1); $r = $this->__aiSort('uasort', $a[0]); $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage); return $r; }
    public function uksort(...$a) { if (__fn_off('uksort')) { throw new Error('Cannot call method uksort when function uksort is disabled'); } $a = self::__n('uksort', $a, 1, 1); $r = $this->__aiSort('uksort', $a[0]); $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage); return $r; }
    public function natsort() { if (__fn_off('natsort')) { throw new Error('Cannot call method natsort when function natsort is disabled'); } $r = $this->__aiSort('natsort', null); $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage); return $r; }
    public function natcasesort() { if (__fn_off('natcasesort')) { throw new Error('Cannot call method natcasesort when function natcasesort is disabled'); } $r = $this->__aiSort('natcasesort', null); $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage); return $r; }
    public function unserialize($data) {
        $this->__aiW();
        $data = (string) $data; $n = strlen($data);
        if ($n === 0) { return; }
        if ($data[0] !== 'x') { throw new UnexpectedValueException('Error at offset ' . (0) . " of $n bytes"); }
        if (($data[1] ?? '') !== ':') { throw new UnexpectedValueException('Error at offset ' . (1) . " of $n bytes"); }
        $f = __unser_at($data, 2);
        if ($f === null || !is_int($f[0])) { throw new UnexpectedValueException('Error at offset ' . (2) . " of $n bytes"); }
        $p = $f[1]; $flags = $f[0]; $st = [];
        if (!($flags & 16777216)) {
            $c = $data[$p] ?? '';
            if ($c !== 'a' && $c !== 'O' && $c !== 'C' && $c !== 'r') { throw new UnexpectedValueException('Error at offset ' . ($p) . " of $n bytes"); }
            $v = __unser_at($data, $p);
            if ($v === null || (!is_array($v[0]) && !is_object($v[0]))) { throw new UnexpectedValueException('Error at offset ' . ($v === null ? $p : $v[1]) . " of $n bytes"); }
            $st = $v[0]; $p = $v[1];
            if (($data[$p] ?? '') !== ';') { throw new UnexpectedValueException('Error at offset ' . ($p) . " of $n bytes"); }
            $p++;
        }
        if (($data[$p] ?? '') !== 'm') { throw new UnexpectedValueException('Error at offset ' . ($p) . " of $n bytes"); }
        if (($data[$p + 1] ?? '') !== ':') { throw new UnexpectedValueException('Error at offset ' . ($p + 1) . " of $n bytes"); }
        $p += 2;
        $m = __unser_at($data, $p);
        if ($m === null) { throw new UnexpectedValueException('Error at offset ' . ($p) . " of $n bytes"); }
        if (!is_array($m[0])) { throw new UnexpectedValueException('Error at offset ' . ($m[1]) . " of $n bytes"); }
        if ($flags & 16777216) { $this->__o = true; $this->__storage = []; $this->__w = true; } // (lot 99) SPL_ARRAY_IS_SELF: built on itself
        elseif (is_object($st)) { __spl_array_backing($st, 'ArrayIterator'); __deprecated_from_caller('ArrayIterator::unserialize(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants'); $this->__o = $st === $this ? true : $st; $this->__storage = []; $this->__w = true; }
        else { $this->__o = null; $this->__storage = $st; $this->__w = false; }
        $this->__flags = 0; // (lot 99) the members are properties even under ARRAY_AS_PROPS, the flag held before or the new one
        foreach (__spl_members($this, $m[0]) as $__k => $__v) { $this->$__k = $__v; }
        $this->__flags = $flags & 65535;
    }
    public function serialize() { return 'x:i:' . ($this->__o === true ? $this->__flags & 65535 | 16777216 : ($this->__flags & 65535) . ';' . serialize($this->__o ?? $this->__storage)) . ';m:' . serialize(__spl_members($this)); }
    public function __serialize() { return [$this->__o === true ? $this->__flags & 65535 | 16777216 : $this->__flags & 65535, $this->__o === true ? null : $this->__o ?? $this->__storage, __spl_members($this), null]; }
    public function __unserialize(array $data) {
        $__m = $data[2] ?? null; $__ic = $data[3] ?? null;
        if (!array_key_exists(0, $data) || !array_key_exists(1, $data) || !is_int($data[0]) || !is_array($__m) || ($__ic !== null && !is_string($__ic))) { throw new UnexpectedValueException('Incomplete or ill-typed serialization data'); }
        $__self = ($data[0] & 16777216) !== 0; // (lot 99) SPL_ARRAY_IS_SELF: built on itself
        if (!$__self && !is_array($data[1]) && !is_object($data[1])) { throw new InvalidArgumentException('Passed variable is not an array or object'); }
        if ($__self) { $this->__o = true; $this->__storage = []; $this->__w = true; }
        elseif (is_object($data[1])) { __spl_array_backing($data[1], 'ArrayIterator'); __deprecated_from_caller('ArrayIterator::__unserialize(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants'); $this->__o = $data[1] === $this ? true : $data[1]; $this->__storage = []; $this->__w = true; }
        else { $this->__o = null; $this->__storage = $data[1]; $this->__w = false; }
        $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage); $this->__pos = 0;
        $this->__flags = 0;
        foreach (__spl_members($this, $__m) as $__k => $__v) { $this->$__k = $__v; }
        $this->__flags = $data[0] & 65535;
    }
    public function rewind() { $this->__keys = array_keys($this->__o !== null ? __spl_ht_of($this, true) : $this->__storage); $this->__pos = 0; }
    public function current() { if (!isset($this->__keys[$this->__pos])) { return null; } if ($this->__o !== null) { return __spl_ht_of($this)[$this->__keys[$this->__pos]] ?? null; } return $this->__storage[$this->__keys[$this->__pos]]; } // (lot 91) past the end: NULL, silently
    public function key() { return $this->__keys[$this->__pos] ?? null; }
    public function next() { $this->__pos++; }
    public function valid() { return $this->__pos < count($this->__keys); }
    public function seek(int $offset) { if ($offset < 0 || $offset >= count($this->__keys)) { throw new OutOfBoundsException("Seek position $offset is out of range"); } $this->__pos = $offset; }
    public function __debugInfo() { $r = __spl_members($this); if ($this->__o !== true) { $r["\0ArrayIterator\0storage"] = $this->__o ?? $this->__storage; } return $r; }
    // (S-195 lot 91) `foreach ($this as &$v)`: the engine walks the table itself, by reference, moving the position.
    private function &__refwalk() { $this->__pos = 0; if ($this->__o === true) { foreach (__spl_ht_of($this, true) as $k => $_) { yield $k => $this->$k; $this->__pos++; } } elseif ($this->__o !== null) { foreach ($this->__o as $k => &$v) { yield $k => $v; $this->__pos++; } } else { foreach ($this->__storage as $k => &$v) { yield $k => $v; $this->__pos++; } } }
    private static function __n($fn, $a, $min, $max) { $n = count($a); if ($n < $min || $n > $max) { $w = $n < $min ? $min : $max; throw new ArgumentCountError("ArrayIterator::$fn() expects " . ($min === $max ? 'exactly' : ($n < $min ? 'at least' : 'at most')) . " $w argument" . ($w === 1 ? '' : 's') . ", $n given"); } return array_values($a); }
    private static function __cfl($f) { $o = $f; if (is_string($f)) { $f = $f + 0; } if (is_float($f) && (!is_finite($f) || $f >= 9.2233720368547758E18 || $f < -9.2233720368547758E18)) { throw new TypeError('ArrayIterator::__construct(): Argument #2 ($flags) must be of type int, ' . get_debug_type($o) . ' given'); } return (int) $f; }
    private static function __fl($fn, $a) { $f = $a[0] ?? SORT_REGULAR; if (is_int($f)) { return $f; } if (is_bool($f) || is_float($f) || (is_string($f) && is_numeric($f))) { return (int) $f; } throw new TypeError("ArrayIterator::$fn(): Argument #1 (\$flags) must be of type int, " . get_debug_type($f) . ' given'); }
    public function &__offsetRef($key) { if (!is_int($key) && !is_string($key) && $key !== null) { $d = null; $key = __spl_key($key, 'ArrayIterator', 0, $d); } if ($this->__w) { $this->__aiW(); if ($key !== null && is_object($this->__o) && ($this->__o instanceof ArrayObject || $this->__o instanceof ArrayIterator)) { return $this->__apRef($key); } $v = $key === null ? null : (__spl_ht_of($this)[$key] ?? null); return $v; } if ($key === null) { $this->__storage[] = null; return $this->__storage[array_key_last($this->__storage)]; } if (!array_key_exists($key, $this->__storage)) { $this->__storage[$key] = null; } return $this->__storage[$key]; }
    // A sort in progress forbids every change; an object behind this one takes the write in its property table.
    private function __aiW() { if ($this->__lock) { throw new Error('Modification of ArrayObject during sorting is prohibited'); } }
    // (lot 93) Zend walks the live table: a deleted element leaves the walk at once, and when it was the current one
    // the position is already on the next.
    private function __aiGone($key) {
        try { $k = array_key_first([$key => 0]); } catch (Throwable $e) { return; }
        $i = ($this->__keys[$this->__pos] ?? null) === $k ? $this->__pos : array_search($k, $this->__keys, true);
        if ($i === false || array_key_exists($k, $this->__o !== null ? __spl_ht_of($this, true) : $this->__storage)) { return; }
        array_splice($this->__keys, $i, 1);
        if ($i < $this->__pos) { $this->__pos--; }
    }
    // (lot 99) ARRAY_AS_PROPS (vm/array_props): isset(), property_exists() and the write fetch of a name that is no property.
    private function __apIsset($n) { return $this->__o !== null ? isset(__spl_ht_of($this)[$n]) : isset($this->__storage[$n]); }
    private function __apHas($n) { return array_key_exists($n, $this->__o !== null ? __spl_ht_of($this) : $this->__storage); }
    private function &__apRef($n) {
        if ($this->__w) { $this->__aiW(); }
        $o = $this->__o === true ? $this : $this->__o;
        if ($o === null) { if (!array_key_exists($n, $this->__storage)) { $this->__storage[$n] = null; } return $this->__storage[$n]; }
        while ($o instanceof ArrayObject || $o instanceof ArrayIterator) {
            $b = $o->__splBack();
            if (is_array($b)) { return $o->__offsetRef($n); }
            if ($b === $o) { $v = __spl_ht_of($o)[$n] ?? null; return $v; }
            $o = $b;
        }
        $there = array_key_exists($n, __spl_ht_of($o));
        if (!$there && property_exists($o, $n)) { $v = null; return $v; }
        if (!$there) { __spl_ht($o, $n, null); }
        return $o->$n;
    }
    public function __splBack() { return $this->__o === true ? $this : $this->__o ?? $this->__storage; }
    // (lot 99) What an ArrayObject / ArrayIterator built on this one does to the array here: 0 set, 1 append, 2 unset, 3 sorted.
    public function __splPut($op, $key, $value) { if ($op === 0) { $this->__storage[$key] = $value; } elseif ($op === 1) { $this->__storage[] = $value; } elseif ($op === 2) { unset($this->__storage[$key]); self::__aiGone($key); } else { $this->__storage = $value; $this->__keys = array_keys($value); } }
    private function __aiSort($fn, $a) {
        $s = $this->__o !== null ? __spl_ht_of($this) : $this->__storage;
        $this->__lock = true; $this->__w = true;
        try {
            switch ($fn) { case 'asort': $r = asort($s, $a); break; case 'ksort': $r = ksort($s, $a); break; case 'uasort': $r = uasort($s, $a); break; case 'uksort': $r = uksort($s, $a); break; case 'natsort': $r = natsort($s); break; default: $r = natcasesort($s); }
        } finally { $this->__lock = false; $this->__w = $this->__o !== null; }
        if ($this->__o === null) { $this->__storage = $s; } else { __spl_ht_sorted($this, $s); }
        return $r;
    }
}
// `RecursiveArrayIterator`: ArrayIterator whose array/object elements are
// recursable children (WpOrg\Requests walks header data through
// RecursiveIteratorIterator(new RecursiveArrayIterator($data))).
class RecursiveArrayIterator extends ArrayIterator implements RecursiveIterator {
    const CHILD_ARRAYS_ONLY = 4;
    public function hasChildren(): bool {
        $cur = $this->current();
        return is_array($cur) || (is_object($cur) && !($this->getFlags() & self::CHILD_ARRAYS_ONLY));
    }
    public function getChildren() {
        $cur = $this->current();
        if (is_object($cur)) { if ($this->getFlags() & self::CHILD_ARRAYS_ONLY) { return null; } if ($cur instanceof static) { return $cur; } }
        elseif (!is_array($cur)) { throw new TypeError('ArrayIterator::__construct(): Argument #1 ($array) must be of type array, ' . get_debug_type($cur) . ' given'); }
        return new static($cur, $this->getFlags());
    }
}
class ArrayObject implements IteratorAggregate, ArrayAccess, Countable {
    const STD_PROP_LIST = 1; const ARRAY_AS_PROPS = 2;
    private $__storage = [];
    private $__o = null; private $__w = false; private $__lock = false; // (lot 99) $__o: the object behind, true for this one itself
    private $__flags = 0;
    private $__ic = 'ArrayIterator';
    // (lot 98) The methods of PHP in PHP's order, then the engine's own, which reflection does not show.
    public function __construct($array = [], $flags = 0, $iteratorClass = 'ArrayIterator') { if (func_num_args() > 3) { throw new ArgumentCountError('ArrayObject::__construct() expects at most 3 arguments, ' . func_num_args() . ' given'); } if (!is_array($array) && !is_object($array)) { throw new TypeError('ArrayObject::__construct(): Argument #1 ($array) must be of type array, ' . (is_bool($array) ? ($array ? 'true' : 'false') : get_debug_type($array)) . ' given'); } if (is_array($flags) || is_object($flags) || (is_string($flags) && !is_numeric($flags))) { throw new TypeError('ArrayObject::__construct(): Argument #2 ($flags) must be of type int, ' . get_debug_type($flags) . ' given'); } $__ic = (is_scalar($iteratorClass) || $iteratorClass instanceof Stringable) ? (string)$iteratorClass : null; if ($__ic === null || !is_a($__ic, 'ArrayIterator', true)) { throw new TypeError('ArrayObject::__construct(): Argument #3 ($iteratorClass) must be a class name derived from ArrayIterator, ' . ($__ic ?? get_debug_type($iteratorClass)) . ' given'); } if (is_object($array)) { __deprecated_from_caller('ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants'); __spl_array_backing($array, get_class($this)); $this->__o = $array === $this ? true : $array; $this->__w = true; } else { $this->__storage = $array; } $this->__flags = func_num_args() < 2 && ($array instanceof ArrayObject || $array instanceof ArrayIterator) ? $array->getFlags() : self::__cfl($flags); if (strcasecmp($__ic, 'ArrayIterator') !== 0) { $this->__ic = (new ReflectionClass($__ic))->getName(); } }
    // (lot 94) Called by name it answers for the key, a null value included; `isset($o[$k])` wants one that is not null.
    public function offsetExists($key) {
        $dim = __dim_isset();
        if ($dim || (!is_int($key) && !is_string($key))) {
            $set = $this->__o !== null ? isset(__spl_ht_of($this)[$key]) : isset($this->__storage[$key]);
            if ($dim || $set) { return $set; }
            $d = null; $key = is_resource($key) ? (int) $key : __spl_key($key, 'ArrayObject', 1, $d);
        }
        return array_key_exists($key, $this->__o !== null ? __spl_ht_of($this) : $this->__storage);
    }
    public function offsetGet($key) {
        if (is_int($key) || is_string($key)) { $v = $this->__storage[$key] ?? null; if ($v !== null) { return $v; } $k = $key; }
        else { $d = null; $k = __spl_key($key, 'ArrayObject', 0, $d); if ($d !== null) { __deprecated_from_caller($d); } }
        $t = $this->__o !== null ? __spl_ht_of($this) : $this->__storage;
        if (array_key_exists($k, $t)) { return $t[$k]; }
        __warning_from_caller('Undefined array key ' . (is_int(array_key_first([$k => 0])) ? $k : '"' . $k . '"'));
        return null;
    }
    public function offsetSet($key, $value) {
        if ($this->__w) { $this->__aoW(); $d = null; __spl_ht_put($this, $key === null ? null : __spl_key($key, 'ArrayObject', 0, $d), $value, $key === null); return; }
        if ($key === null) { $this->__storage[] = $value; return; }
        try { $this->__storage[$key] = $value; } catch (TypeError $e) { throw new TypeError('Cannot access offset of type ' . get_debug_type($key) . ' on ArrayObject'); }
    }
    public function offsetUnset($key) {
        if ($this->__w) { $this->__aoW(); $d = null; __spl_ht_del($this, __spl_key($key, 'ArrayObject', 2, $d)); return; }
        try { unset($this->__storage[$key]); } catch (TypeError $e) { throw new TypeError('Cannot unset offset of type ' . get_debug_type($key) . ' on ArrayObject'); }
    }
    public function append($value) { if ($this->__w) { $this->__aoW(); __spl_ht_put($this, null, $value, true); return; } $this->__storage[] = $value; }
    public function getArrayCopy() { return $this->__o !== null ? __spl_ht_of($this) : $this->__storage; }
    public function count() { return $this->__o !== null ? count(__spl_ht_of($this, true)) : count($this->__storage); }
    public function getFlags() { return $this->__flags; }
    public function setFlags(...$a) { $a = self::__n('setFlags', $a, 1, 1); $this->__flags = self::__fl('setFlags', $a); }
    // (S-195 lot 72) the sort family, the flags, exchangeArray() and the iterator class: they were "Call to undefined method".
    public function asort(...$a) { if (__fn_off('asort')) { throw new Error('Cannot call method asort when function asort is disabled'); } $a = self::__n('asort', $a, 0, 1); return $this->__aoSort('asort', self::__fl('asort', $a)); }
    public function ksort(...$a) { if (__fn_off('ksort')) { throw new Error('Cannot call method ksort when function ksort is disabled'); } $a = self::__n('ksort', $a, 0, 1); return $this->__aoSort('ksort', self::__fl('ksort', $a)); }
    public function uasort(...$a) { if (__fn_off('uasort')) { throw new Error('Cannot call method uasort when function uasort is disabled'); } $a = self::__n('uasort', $a, 1, 1); return $this->__aoSort('uasort', $a[0]); }
    public function uksort(...$a) { if (__fn_off('uksort')) { throw new Error('Cannot call method uksort when function uksort is disabled'); } $a = self::__n('uksort', $a, 1, 1); return $this->__aoSort('uksort', $a[0]); }
    public function natsort() { if (__fn_off('natsort')) { throw new Error('Cannot call method natsort when function natsort is disabled'); } return $this->__aoSort('natsort', null); }
    public function natcasesort() { if (__fn_off('natcasesort')) { throw new Error('Cannot call method natcasesort when function natcasesort is disabled'); } return $this->__aoSort('natcasesort', null); }
    public function unserialize($data) {
        $this->__aoW();
        $data = (string) $data; $n = strlen($data);
        if ($n === 0) { return; }
        if ($data[0] !== 'x') { throw new UnexpectedValueException('Error at offset ' . (0) . " of $n bytes"); }
        if (($data[1] ?? '') !== ':') { throw new UnexpectedValueException('Error at offset ' . (1) . " of $n bytes"); }
        $f = __unser_at($data, 2);
        if ($f === null || !is_int($f[0])) { throw new UnexpectedValueException('Error at offset ' . (2) . " of $n bytes"); }
        $p = $f[1]; $flags = $f[0]; $st = [];
        if (!($flags & 16777216)) {
            $c = $data[$p] ?? '';
            if ($c !== 'a' && $c !== 'O' && $c !== 'C' && $c !== 'r') { throw new UnexpectedValueException('Error at offset ' . ($p) . " of $n bytes"); }
            $v = __unser_at($data, $p);
            if ($v === null || (!is_array($v[0]) && !is_object($v[0]))) { throw new UnexpectedValueException('Error at offset ' . ($v === null ? $p : $v[1]) . " of $n bytes"); }
            $st = $v[0]; $p = $v[1];
            if (($data[$p] ?? '') !== ';') { throw new UnexpectedValueException('Error at offset ' . ($p) . " of $n bytes"); }
            $p++;
        }
        if (($data[$p] ?? '') !== 'm') { throw new UnexpectedValueException('Error at offset ' . ($p) . " of $n bytes"); }
        if (($data[$p + 1] ?? '') !== ':') { throw new UnexpectedValueException('Error at offset ' . ($p + 1) . " of $n bytes"); }
        $p += 2;
        $m = __unser_at($data, $p);
        if ($m === null) { throw new UnexpectedValueException('Error at offset ' . ($p) . " of $n bytes"); }
        if (!is_array($m[0])) { throw new UnexpectedValueException('Error at offset ' . ($m[1]) . " of $n bytes"); }
        if ($flags & 16777216) { $this->__o = true; $this->__storage = []; $this->__w = true; } // (lot 99) SPL_ARRAY_IS_SELF: built on itself
        elseif (is_object($st)) { __spl_array_backing($st, 'ArrayObject'); __deprecated_from_caller('ArrayObject::unserialize(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants'); $this->__o = $st === $this ? true : $st; $this->__storage = []; $this->__w = true; }
        else { $this->__o = null; $this->__storage = $st; $this->__w = false; }
        $this->__flags = 0; // (lot 99) the members are properties even under ARRAY_AS_PROPS, the flag held before or the new one
        foreach (__spl_members($this, $m[0]) as $__k => $__v) { $this->$__k = $__v; }
        $this->__flags = $flags & 65535;
    }
    public function serialize() { return 'x:i:' . ($this->__o === true ? $this->__flags & 65535 | 16777216 : ($this->__flags & 65535) . ';' . serialize($this->__o ?? $this->__storage)) . ';m:' . serialize(__spl_members($this)); }
    public function __serialize() { return [$this->__o === true ? $this->__flags & 65535 | 16777216 : $this->__flags & 65535, $this->__o === true ? null : $this->__o ?? $this->__storage, __spl_members($this), $this->__ic === 'ArrayIterator' ? null : $this->__ic]; }
    public function __unserialize(array $data) {
        $__m = $data[2] ?? null; $__ic = $data[3] ?? null;
        if (!array_key_exists(0, $data) || !array_key_exists(1, $data) || !is_int($data[0]) || !is_array($__m) || ($__ic !== null && !is_string($__ic))) { throw new UnexpectedValueException('Incomplete or ill-typed serialization data'); }
        $__self = ($data[0] & 16777216) !== 0; // (lot 99) SPL_ARRAY_IS_SELF: built on itself
        if (!$__self && !is_array($data[1]) && !is_object($data[1])) { throw new InvalidArgumentException('Passed variable is not an array or object'); }
        if ($__self) { $this->__o = true; $this->__storage = []; $this->__w = true; }
        elseif (is_object($data[1])) { __spl_array_backing($data[1], 'ArrayObject'); __deprecated_from_caller('ArrayObject::__unserialize(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants'); $this->__o = $data[1] === $this ? true : $data[1]; $this->__storage = []; $this->__w = true; }
        else { $this->__o = null; $this->__storage = $data[1]; $this->__w = false; }
        $this->__flags = 0;
        foreach (__spl_members($this, $__m) as $__k => $__v) { $this->$__k = $__v; }
        $this->__flags = $data[0] & 65535;
        if ($__ic !== null && !class_exists($__ic)) { throw new UnexpectedValueException("Cannot deserialize ArrayObject with iterator class '$__ic'; no such class exists"); }
        if ($__ic !== null && !is_a($__ic, 'Iterator', true)) { throw new UnexpectedValueException("Cannot deserialize ArrayObject with iterator class '$__ic'; this class does not implement the Iterator interface"); }
        if ($__ic !== null) { $this->__ic = (new ReflectionClass($__ic))->getName(); }
    }
    public function getIterator() {
        if ($this->__o !== null) {
            // (lot 99) Built on itself: so is its iterator, which then walks its own (absent) properties and not these.
            if ($this->__o === true) { $it = $this->__ic === 'ArrayIterator' ? new ArrayIterator() : (new ReflectionClass($this->__ic))->newInstanceWithoutConstructor(); $it->__unserialize([$this->__flags & 65535 | 16777216, null, [], null]); return $it; }
            $a = __spl_ht_of($this, true);
        } else { $a = $this->__storage; }
        if ($this->__ic === 'ArrayIterator') { return new ArrayIterator($a, $this->__flags); }
        $it = (new ReflectionClass($this->__ic))->newInstanceWithoutConstructor(); // Zend does not run the constructor either
        $it->__unserialize([$this->__flags & 65535, $a, [], null]);
        return $it;
    }
    public function exchangeArray(...$a) {
        $a = self::__n('exchangeArray', $a, 1, 1);
        $n = $a[0];
        if (!is_array($n) && !is_object($n)) { throw new TypeError('ArrayObject::exchangeArray(): Argument #1 ($array) must be of type array, ' . (is_bool($n) ? ($n ? 'true' : 'false') : get_debug_type($n)) . ' given'); }
        if (is_object($n)) { __deprecated_from_caller('ArrayObject::exchangeArray(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants'); __spl_array_backing($n, get_class($this)); }
        $this->__aoW();
        $old = $this->__o !== null ? __spl_ht_of($this) : $this->__storage;
        if (is_object($n)) { $this->__o = $n === $this ? true : $n; $this->__storage = []; $this->__w = true; } else { $this->__o = null; $this->__storage = $n; $this->__w = false; }
        return $old;
    }
    public function setIteratorClass(...$a) { $a = self::__n('setIteratorClass', $a, 1, 1); $this->__ic = self::__itc('setIteratorClass', $a[0]); }
    public function getIteratorClass() { return $this->__ic; }
    public function __debugInfo() { $r = __spl_members($this); if ($this->__o !== true) { $r["\0ArrayObject\0storage"] = $this->__o ?? $this->__storage; } return $r; }
    public function __clone() { if (is_object($this->__o)) { $this->__storage = __spl_ht_of($this); $this->__o = null; $this->__w = false; } }
    // (S-195 lot 91) `foreach ($this as &$v)`: the engine walks the table itself, by reference (spl_array_get_iterator).
    private function &__refwalk() { if ($this->__o === true) { foreach (__spl_ht_of($this, true) as $k => $_) { yield $k => $this->$k; } } elseif ($this->__o !== null) { foreach ($this->__o as $k => &$v) { yield $k => $v; } } else { foreach ($this->__storage as $k => &$v) { yield $k => $v; } } }
    private static function __n($fn, $a, $min, $max) { $n = count($a); if ($n < $min || $n > $max) { $w = $n < $min ? $min : $max; throw new ArgumentCountError("ArrayObject::$fn() expects " . ($min === $max ? 'exactly' : ($n < $min ? 'at least' : 'at most')) . " $w argument" . ($w === 1 ? '' : 's') . ", $n given"); } return array_values($a); }
    private static function __cfl($f) { $o = $f; if (is_string($f)) { $f = $f + 0; } if (is_float($f) && (!is_finite($f) || $f >= 9.2233720368547758E18 || $f < -9.2233720368547758E18)) { throw new TypeError('ArrayObject::__construct(): Argument #2 ($flags) must be of type int, ' . get_debug_type($o) . ' given'); } return (int) $f; }
    private static function __fl($fn, $a) { $f = $a[0] ?? SORT_REGULAR; if (is_int($f)) { return $f; } if (is_bool($f) || is_float($f) || (is_string($f) && is_numeric($f))) { return (int) $f; } throw new TypeError("ArrayObject::$fn(): Argument #1 (\$flags) must be of type int, " . get_debug_type($f) . ' given'); }
    private static function __itc($fn, $c) { $s = (is_scalar($c) || $c instanceof Stringable) ? (string) $c : null; if ($s === null || !is_a($s, 'ArrayIterator', true)) { throw new TypeError("ArrayObject::$fn(): Argument #1 (\$iteratorClass) must be a class name derived from ArrayIterator, " . ($s ?? get_debug_type($c)) . ' given'); } return strcasecmp($s, 'ArrayIterator') === 0 ? 'ArrayIterator' : (new ReflectionClass($s))->getName(); }
    public function &__offsetRef($key) { if (!is_int($key) && !is_string($key) && $key !== null) { $d = null; $key = __spl_key($key, 'ArrayObject', 0, $d); } if ($this->__w) { $this->__aoW(); if ($key !== null && is_object($this->__o) && ($this->__o instanceof ArrayObject || $this->__o instanceof ArrayIterator)) { return $this->__apRef($key); } $v = $key === null ? null : (__spl_ht_of($this)[$key] ?? null); return $v; } if ($key === null) { $this->__storage[] = null; return $this->__storage[array_key_last($this->__storage)]; } if (!array_key_exists($key, $this->__storage)) { $this->__storage[$key] = null; } return $this->__storage[$key]; }
    // A sort in progress forbids every change; an object behind this one takes the write in its property table.
    private function __aoW() { if ($this->__lock) { throw new Error('Modification of ArrayObject during sorting is prohibited'); } }
    // (lot 99) ARRAY_AS_PROPS (vm/array_props): isset(), property_exists() and the write fetch of a name that is no property.
    private function __apIsset($n) { return $this->__o !== null ? isset(__spl_ht_of($this)[$n]) : isset($this->__storage[$n]); }
    private function __apHas($n) { return array_key_exists($n, $this->__o !== null ? __spl_ht_of($this) : $this->__storage); }
    private function &__apRef($n) {
        if ($this->__w) { $this->__aoW(); }
        $o = $this->__o === true ? $this : $this->__o;
        if ($o === null) { if (!array_key_exists($n, $this->__storage)) { $this->__storage[$n] = null; } return $this->__storage[$n]; }
        while ($o instanceof ArrayObject || $o instanceof ArrayIterator) {
            $b = $o->__splBack();
            if (is_array($b)) { return $o->__offsetRef($n); }
            if ($b === $o) { $v = __spl_ht_of($o)[$n] ?? null; return $v; }
            $o = $b;
        }
        $there = array_key_exists($n, __spl_ht_of($o));
        if (!$there && property_exists($o, $n)) { $v = null; return $v; }
        if (!$there) { __spl_ht($o, $n, null); }
        return $o->$n;
    }
    public function __splBack() { return $this->__o === true ? $this : $this->__o ?? $this->__storage; }
    // (lot 99) What an ArrayObject / ArrayIterator built on this one does to the array here: 0 set, 1 append, 2 unset, 3 sorted.
    public function __splPut($op, $key, $value) { if ($op === 0) { $this->__storage[$key] = $value; } elseif ($op === 1) { $this->__storage[] = $value; } elseif ($op === 2) { unset($this->__storage[$key]); } else { $this->__storage = $value; } }
    private function __aoSort($fn, $a) {
        $s = $this->__o !== null ? __spl_ht_of($this) : $this->__storage;
        $this->__lock = true; $this->__w = true;
        try {
            switch ($fn) { case 'asort': $r = asort($s, $a); break; case 'ksort': $r = ksort($s, $a); break; case 'uasort': $r = uasort($s, $a); break; case 'uksort': $r = uksort($s, $a); break; case 'natsort': $r = natsort($s); break; default: $r = natcasesort($s); }
        } finally { $this->__lock = false; $this->__w = $this->__o !== null; }
        if ($this->__o === null) { $this->__storage = $s; } else { __spl_ht_sorted($this, $s); }
        return $r;
    }
}
// `IteratorIterator` wraps any Traversable as a concrete `Iterator`, resolving an
// `IteratorAggregate` to its inner iterator once at construction; protocol calls
// delegate to the inner. `getInnerIterator()` returns the wrapped iterator.
class IteratorIterator implements OuterIterator {
    // Zend's dual iterator (spl_dual_it): the current element and key are fetched once, after rewind() and next(), and served from there.
    private $__it = null; private $__ok = false; private $__cur = null; private $__key = null;
    public function __construct($iterator, $class = null) { $this->__ditInit($iterator, 'IteratorIterator'); }
    public function __ditInit($it, $base) {
        if ($this->__it !== null) { throw new BadMethodCallException($base . '::getIterator() must be called exactly once per instance'); }
        if ($it instanceof IteratorAggregate) { $it = $it->getIterator(); }
        $this->__it = $it;
    }
    public static function __ditBad() { throw new Error('The object is in an invalid state as the parent constructor was not called'); }
    public function __ditIt() { return $this->__it ?? self::__ditBad(); }
    public function __ditSet($it) { $this->__it = $it; }
    public function __ditFree() { $this->__ok = false; $this->__cur = null; $this->__key = null; }
    public function __ditFetch($more) {
        $this->__ok = false; $this->__cur = null; $this->__key = null;
        $it = $this->__it ?? self::__ditBad();
        if ($more && !$it->valid()) { return false; }
        $this->__cur = $it->current(); $this->__key = $it->key(); $this->__ok = true;
        return true;
    }
    public function getInnerIterator() { return $this->__it ?? self::__ditBad(); }
    public function rewind() {
        $it = $this->__it ?? self::__ditBad(); $this->__ok = false; $this->__cur = null; $this->__key = null; $it->rewind();
        if ($it->valid()) { $this->__cur = $it->current(); $this->__key = $it->key(); $this->__ok = true; }
    }
    public function valid() { if ($this->__it === null) { self::__ditBad(); } return $this->__ok; }
    public function current() { if ($this->__it === null) { self::__ditBad(); } return $this->__cur; }
    public function key() { if ($this->__it === null) { self::__ditBad(); } return $this->__key; }
    public function next() {
        $it = $this->__it ?? self::__ditBad(); $this->__ok = false; $this->__cur = null; $this->__key = null; $it->next();
        if ($it->valid()) { $this->__cur = $it->current(); $this->__key = $it->key(); $this->__ok = true; }
    }
    // FilterIterator's rewind()/next() (spl_filter_it_fetch): fetch, ask accept(), move the inner iterator on, until one is accepted.
    public function __ditFilt($rewind) {
        $it = $this->__it ?? self::__ditBad(); $this->__ok = false; $this->__cur = null; $this->__key = null;
        if ($rewind) { $it->rewind(); } else { $it->next(); }
        while ($it->valid()) {
            $this->__cur = $it->current(); $this->__key = $it->key(); $this->__ok = true;
            if ($this->accept()) { return; }
            $it->next(); $this->__ok = false; $this->__cur = null; $this->__key = null;
        }
    }
    // AppendIterator::current(): Zend fetches again at every call.
    public function __ditRe() { $this->__ditFetch(true); return $this->__cur; }
    // SPL's dual-iterators forward unknown method calls to the inner iterator
    // (spl_dual_it_call_method): `$filterIt->getFilename()` reaches the
    // wrapped (Recursive)DirectoryIterator down the chain. Symfony Finder's
    // whole Iterator/ stack leans on this.
    public function __call($name, $args) {
        if (!method_exists($this->__it, $name) && ($this->__it instanceof IteratorIterator || !is_callable([$this->__it, $name]))) {
            // Zend refuses the call before any frame exists: the frame of this __call leaves the trace.
            $e = new Error('Call to undefined method ' . static::class . '::' . $name . '()'); $ls = explode("\n", $e->getTraceAsString()); array_shift($ls);
            foreach ($ls as $i => $l) { $ls[$i] = '#' . $i . substr($l, strpos($l, ' ')); }
            __spl_ht($e, "\0Error\0trace", array_slice($e->getTrace(), 1)); __spl_ht($e, "\0Error\0traceString", implode("\n", $ls)); throw $e;
        }
        return $this->__it->$name(...$args);
    }
}
interface SplObserver {
    public function update(SplSubject $subject): void;
}
interface SplSubject {
    public function attach(SplObserver $observer): void;
    public function detach(SplObserver $observer): void;
    public function notify(): void;
}
interface OuterIterator extends Iterator {
    public function getInnerIterator();
}
interface RecursiveIterator extends Iterator {
    public function hasChildren();
    public function getChildren();
}
// `FilterIterator`: skip inner entries the subclass's accept() rejects --
// rewind/next fast-forward to the next accepted position (Symfony Finder's
// whole Iterator/ directory is built on it).
abstract class FilterIterator extends IteratorIterator {
    abstract public function accept(): bool;
    public function __construct($iterator) { $this->__ditInit($iterator, 'FilterIterator'); }
    public function rewind() { $this->__ditFilt(true); }
    public function next() { $this->__ditFilt(false); }
}
class CallbackFilterIterator extends FilterIterator {
    private $__cb;
    public function __construct($iterator, $callback) {
        $this->__ditInit($iterator, 'CallbackFilterIterator');
        __zpp_callable('CallbackFilterIterator::__construct', 2, 'callback', $callback); // (lot 91) refused on entry, with Zend's reason
        $this->__cb = $callback;
    }
    public function accept(): bool {
        $cb = $this->__cb;
        return (bool) $cb(parent::current(), parent::key(), $this->__ditIt());
    }
}
// `RecursiveFilterIterator`: FilterIterator over a RecursiveIterator; children
// are wrapped in the SUBCLASS (new static) so the filter applies at every
// depth (PHPUnit's Runner/Filter iterators are built on it).
abstract class RecursiveFilterIterator extends FilterIterator implements RecursiveIterator {
    public function hasChildren(): bool {
        return $this->getInnerIterator()->hasChildren();
    }
    public function getChildren() {
        return new static($this->getInnerIterator()->getChildren());
    }
}
// `AppendIterator`: iterate several iterators in sequence. Each appended
// iterator is rewound when it becomes current (append-after-start supported).
class AppendIterator extends IteratorIterator {
    // Zend keeps the appended iterators in an ArrayIterator and walks it: here a list and an index, same steps. "No inner iterator" is an EmptyIterator.
    private $__its = null; private $__idx = 0; private $__none = null;
    public function __construct() {
        if ($this->__its !== null) { throw new BadMethodCallException('AppendIterator::getIterator() must be called exactly once per instance'); }
        $this->__its = []; $this->__none = new EmptyIterator(); $this->__ditSet($this->__none);
    }
    public function __appNext() {
        $this->__ditFree(); $this->__ditSet($this->__none);
        if ($this->__idx < count($this->__its)) { $it = $this->__its[$this->__idx]; $this->__ditSet($it); $it->rewind(); return true; }
        return false;
    }
    public function __appFetch() {
        while (!$this->__ditIt()->valid()) { $this->__idx++; if (!$this->__appNext()) { return; } }
        $this->__ditFetch(false);
    }
    public function append(Iterator $iterator) {
        $in = $this->__ditIt();
        if ($this->__idx < count($this->__its) && !$in->valid()) { $this->__its[] = $iterator; $this->__idx++; } else { $this->__its[] = $iterator; }
        if ($in === $this->__none || !$in->valid()) {
            if ($this->__idx >= count($this->__its)) { $this->__idx = 0; }
            do { if (!$this->__appNext()) { break; } } while ($this->__ditIt() !== $iterator);
            $this->__appFetch();
        }
    }
    public function getInnerIterator() { $in = $this->__ditIt(); return $in === $this->__none ? null : $in; }
    public function rewind() { $this->__ditIt(); $this->__idx = 0; if ($this->__appNext()) { $this->__appFetch(); } }
    public function current() { return $this->__ditRe(); }
    public function next() {
        $in = $this->__ditIt();
        if ($in->valid()) { $in->next(); }
        while (!$in->valid()) { $this->__idx++; if (!$this->__appNext()) { return; } $in = $this->__ditIt(); }
        $this->__ditFetch(false);
    }
    public function getIteratorIndex() { $this->__ditIt(); return $this->__idx < count($this->__its) ? $this->__idx : null; }
    public function getArrayIterator() { $this->__ditIt(); return new ArrayIterator($this->__its); }
}
// `SplFixedArray`: a fixed-size, integer-indexed array. Backed by `$__storage`
// filled with nulls to `$__size`; out-of-range offsets throw RuntimeException.
class SplFixedArray implements IteratorAggregate, ArrayAccess, Countable, JsonSerializable {
    private $__storage = [];
    private $__size = 0;
    public function __construct($size = 0) {
        $size = __spl_int('SplFixedArray::__construct', 1, 'size', $size, $d); if ($d) { __deprecated_from_caller($d); }
        if ($size < 0) { throw new ValueError('SplFixedArray::__construct(): Argument #1 ($size) must be greater than or equal to 0'); }
        if ($this->__size) { return; }
        $this->__size = $size; $this->__storage = $size ? array_fill(0, $size, null) : [];
    }
    // spl_offset_convert_to_long: an int, a bool, a float, or the canonical decimal string of an int.
    private function __fxI($i, &$d) {
        $d = null;
        if (is_int($i)) { return $i; }
        if (is_bool($i)) { return (int) $i; }
        if (is_float($i)) {
            if ($i != (int) $i) { $d = 'Implicit conversion from float ' . var_export($i, true) . ' to int loses precision'; }
            return (int) $i;
        }
        if (is_string($i) && (string) (int) $i === $i) { return (int) $i; }
        if (is_resource($i)) { $d = 'Resource ID#' . (int) $i . ' used as offset, casting to integer (' . (int) $i . ')'; return (int) $i; }
        throw new TypeError('Cannot access offset of type ' . get_debug_type($i) . ' on SplFixedArray');
    }
    public function getSize() { return $this->__size; }
    public function setSize($size) {
        $size = __spl_int('SplFixedArray::setSize', 1, 'size', $size, $d); if ($d) { __deprecated_from_caller($d); }
        if ($size < 0) { throw new ValueError('SplFixedArray::setSize(): Argument #1 ($size) must be greater than or equal to 0'); }
        if ($size < $this->__size) {
            $this->__storage = array_slice($this->__storage, 0, $size);
        } else {
            for ($i = $this->__size; $i < $size; $i++) { $this->__storage[$i] = null; }
        }
        $this->__size = $size;
        return true;
    }
    public function count() { return $this->__size; }
    public function toArray() { return $this->__storage; }
    public function offsetExists($index) {
        $i = $this->__fxI($index, $d); if ($d) { $d[0] === 'R' ? __warning_from_caller($d) : __deprecated_from_caller($d); }
        return $i >= 0 && $i < $this->__size && $this->__storage[$i] !== null;
    }
    public function offsetGet($index) {
        $i = $this->__fxI($index, $d); if ($d) { $d[0] === 'R' ? __warning_from_caller($d) : __deprecated_from_caller($d); }
        if ($i < 0 || $i >= $this->__size) { throw new OutOfBoundsException('Index invalid or out of range'); }
        return $this->__storage[$i];
    }
    public function offsetSet($index, $value) {
        if ($index === null) { throw new Error('[] operator not supported for SplFixedArray'); }
        $i = $this->__fxI($index, $d); if ($d) { $d[0] === 'R' ? __warning_from_caller($d) : __deprecated_from_caller($d); }
        if ($i < 0 || $i >= $this->__size) { throw new OutOfBoundsException('Index invalid or out of range'); }
        $this->__storage[$i] = $value;
    }
    public function offsetUnset($index) {
        $i = $this->__fxI($index, $d); if ($d) { $d[0] === 'R' ? __warning_from_caller($d) : __deprecated_from_caller($d); }
        if ($i < 0 || $i >= $this->__size) { throw new OutOfBoundsException('Index invalid or out of range'); }
        $this->__storage[$i] = null;
    }
    public function getIterator(): Iterator { for ($i = 0; $i < $this->__size; $i++) { yield $i => $this->__storage[$i]; } }
    public function jsonSerialize(): array { return $this->__storage; }
    // spl_fixedarray.c: the elements under their index, then the members (as var_dump shows them too).
    public function __serialize() { $r = $this->__storage; foreach (__spl_members($this) as $k => $v) { $r[$k] = $v; } return $r; }
    public function __unserialize(array $data) {
        if ($this->__size) { return; }
        $e = []; $m = [];
        foreach ($data as $k => $v) { if (is_int($k)) { $e[] = $v; } else { $m[$k] = $v; } }
        $this->__storage = $e; $this->__size = count($e);
        foreach (__spl_members($this, $m) as $k => $v) { $this->$k = $v; }
    }
    public function __debugInfo() { return $this->__serialize(); }
    public static function fromArray($array, $preserveKeys = true) {
        $a = new SplFixedArray();
        if ($preserveKeys && $array) {
            $max = 0;
            foreach ($array as $k => $v) {
                if (!is_int($k) || $k < 0) { throw new InvalidArgumentException('array must contain only positive integer keys'); }
                if ($k > $max) { $max = $k; }
            }
            if ($max === PHP_INT_MAX) { throw new InvalidArgumentException('integer overflow detected'); }
            $a->__size = $max + 1; $a->__storage = array_fill(0, $max + 1, null);
            foreach ($array as $k => $v) { $a->__storage[$k] = $v; }
        } else {
            $a->__storage = array_values($array); $a->__size = count($array);
        }
        return $a;
    }
}

// S-195 p.99: iterator_apply() — the callback runs once per element (it is NOT handed the element) until it answers falsy;
// the count includes the call that stopped the walk (spl_iterator_apply).
// S-195 lot 92: the default autoloader `spl_autoload_register()` installs when given no callback.
function spl_autoload_extensions(?string $file_extensions = null): string {
    static $e = '.inc,.php';
    if ($file_extensions !== null) { $e = $file_extensions; }
    return $e;
}
function spl_autoload(string $class, ?string $file_extensions = null): void {
    // (phpr's own `include` does not search the include_path: the loader walks it itself, then the caller's directory.)
    $base = str_replace('\\', '/', strtolower($class));
    $dirs = explode(PATH_SEPARATOR, get_include_path());
    foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS) as $fr) {
        if (isset($fr['file'])) { $dirs[] = dirname($fr['file']); break; }
    }
    foreach (explode(',', $file_extensions ?? spl_autoload_extensions()) as $ext) {
        foreach ($dirs as $d) {
            $f = ($d === '' ? '.' : $d) . '/' . $base . $ext;
            if (is_file($f)) {
                require_once realpath($f);
                if (class_exists($class, false) || interface_exists($class, false) || trait_exists($class, false)) { return; }
                break;
            }
        }
    }
}
function iterator_apply($iterator = null, $callback = null, $args = null) {
    $argc = func_num_args();
    if ($argc < 2 || $argc > 3) { throw new ArgumentCountError('iterator_apply() expects at ' . ($argc < 2 ? 'least 2' : 'most 3') . " arguments, $argc given"); }
    if (!($iterator instanceof Traversable)) { throw new TypeError('iterator_apply(): Argument #1 ($iterator) must be of type Traversable, ' . get_debug_type($iterator) . ' given'); }
    __zpp_callable('iterator_apply', 2, 'callback', $callback); // (lot 91)
    if ($args !== null && !is_array($args)) { throw new TypeError('iterator_apply(): Argument #3 ($args) must be of type ?array, ' . get_debug_type($args) . ' given'); }
    $it = $iterator;
    while ($it instanceof IteratorAggregate) { $it = $it->getIterator(); }
    $n = 0;
    for ($it->rewind(); $it->valid(); $it->next()) {
        $n++;
        if (!$callback(...($args ?? []))) { break; }
    }
    return $n;
}
// --- S-195 lot 71: the SPL classes that were missing -----------------------------------------------------------
// `LimitIterator`: a window [offset, offset + limit) over the inner iterator (limit -1: to the end).
class LimitIterator extends IteratorIterator {
    private $__off; private $__lim; private $__pos = 0;
    public function __construct(Iterator $iterator, int $offset = 0, int $limit = -1) {
        if ($offset < 0) { throw new ValueError('LimitIterator::__construct(): Argument #2 ($offset) must be greater than or equal to 0'); }
        if ($limit < -1) { throw new ValueError('LimitIterator::__construct(): Argument #3 ($limit) must be greater than or equal to -1'); }
        $this->__ditInit($iterator, 'LimitIterator');
        $this->__off = $offset; $this->__lim = $limit;
    }
    public function seek(int $offset) { return $this->__limSeek($offset); }
    public function __limSeek($offset) {
        $this->__ditFree();
        if ($offset < $this->__off) { throw new OutOfBoundsException("Cannot seek to $offset which is below the offset {$this->__off}"); }
        if ($this->__lim != -1 && $offset >= $this->__off + $this->__lim) { throw new OutOfBoundsException("Cannot seek to $offset which is behind offset {$this->__off} plus count {$this->__lim}"); }
        $it = $this->__ditIt();
        if ($offset != $this->__pos && $it instanceof SeekableIterator) {
            $it->seek($offset);
            $this->__pos = $offset;
            if (($this->__lim == -1 || $this->__pos - $this->__off < $this->__lim) && $it->valid()) { $this->__ditFetch(false); }
        } else {
            if ($offset < $this->__pos) { $this->__pos = 0; $it->rewind(); }
            while ($offset > $this->__pos && $it->valid()) { $it->next(); $this->__pos++; }
            if ($it->valid()) { $this->__ditFetch(true); }
        }
        return $this->__pos;
    }
    public function rewind() { $it = $this->__ditIt(); $this->__ditFree(); $this->__pos = 0; $it->rewind(); $this->__limSeek($this->__off); }
    public function valid() { return ($this->__lim == -1 || $this->__pos - $this->__off < $this->__lim) && parent::valid(); }
    public function next() {
        $this->__pos++;
        if ($this->__lim == -1 || $this->__pos - $this->__off < $this->__lim) { parent::next(); } else { $this->__ditFree(); $this->__ditIt()->next(); }
    }
    public function getPosition() { return $this->__pos; }
}
// `NoRewindIterator`: rewind() does nothing; everything else goes straight to the inner iterator.
class NoRewindIterator extends IteratorIterator {
    public function __construct(Iterator $iterator) { $this->__ditInit($iterator, 'NoRewindIterator'); }
    private $__nrHas = false; private $__nrCur = null; // Zend asks the inner iterator for its current element once per position
    public function rewind() { $this->__ditIt(); }
    public function valid() { return $this->__ditIt()->valid(); }
    public function key() { return $this->__ditIt()->key(); }
    public function current() { if (!$this->__nrHas) { $this->__nrCur = $this->__ditIt()->current(); $this->__nrHas = true; } return $this->__nrCur; }
    public function next() { $this->__nrHas = false; $this->__nrCur = null; $this->__ditIt()->next(); }
}
// `InfiniteIterator`: past the end, the inner iterator starts again.
class InfiniteIterator extends IteratorIterator {
    public function __construct(Iterator $iterator) { $this->__ditInit($iterator, 'InfiniteIterator'); }
    public function next() {
        $it = $this->__ditIt(); $this->__ditFree(); $it->next();
        if ($it->valid()) { $this->__ditFetch(false); } else { $it->rewind(); if ($it->valid()) { $this->__ditFetch(false); } }
    }
}
// `ParentIterator`: only the entries that have children.
class ParentIterator extends RecursiveFilterIterator {
    public function __construct(RecursiveIterator $iterator) { $this->__ditInit($iterator, 'ParentIterator'); }
    public function accept(): bool { return $this->getInnerIterator()->hasChildren(); }
}
class RecursiveCallbackFilterIterator extends CallbackFilterIterator implements RecursiveIterator {
    private $__rcb;
    public function __construct(RecursiveIterator $iterator, callable $callback) {
        parent::__construct($iterator, $callback);
        $this->__rcb = $callback;
    }
    public function hasChildren() { return $this->getInnerIterator()->hasChildren(); }
    public function getChildren() { return new static($this->getInnerIterator()->getChildren(), $this->__rcb); }
}
// `CachingIterator`: one element of look-ahead (hasNext()), optionally the whole run kept (FULL_CACHE).
class CachingIterator extends IteratorIterator implements ArrayAccess, Countable, Stringable {
    const CALL_TOSTRING = 1; const CATCH_GET_CHILD = 16; const TOSTRING_USE_KEY = 2; const TOSTRING_USE_CURRENT = 4;
    const TOSTRING_USE_INNER = 8; const FULL_CACHE = 256;
    private $__fl; private $__ok = false; private $__cur = null; private $__key = null; private $__str = null; private $__cache = [];
    public function __construct(Iterator $iterator, int $flags = self::CALL_TOSTRING) {
        self::__flagsOk($flags, '__construct', 2);
        $this->__ditInit($iterator, 'CachingIterator');
        $this->__fl = $flags;
    }
    private static function __flagsOk($flags, $fn, $n) {
        $one = $flags & (self::CALL_TOSTRING | self::TOSTRING_USE_KEY | self::TOSTRING_USE_CURRENT | self::TOSTRING_USE_INNER);
        if ($one & ($one - 1)) { throw new ValueError("CachingIterator::$fn(): Argument #$n (\$flags) must contain only one of CachingIterator::CALL_TOSTRING, CachingIterator::TOSTRING_USE_KEY, CachingIterator::TOSTRING_USE_CURRENT, or CachingIterator::TOSTRING_USE_INNER"); }
    }
    protected function __fetch() {
        $it = $this->getInnerIterator();
        if ($this->__ok = $it->valid()) {
            $this->__cur = $it->current(); $this->__key = $it->key();
            if ($this->__fl & self::CALL_TOSTRING) { $this->__str = is_object($this->__cur) ? $this->__cur->__toString() : (string) $this->__cur; }
            elseif ($this->__fl & self::TOSTRING_USE_INNER) { $this->__str = (string) $it; } // (lot 94) taken before the inner iterator moves on
            if ($this->__fl & self::FULL_CACHE) { $this->__cache[$this->__key] = $this->__cur; }
            $this->__more();
            $it->next();
        } else {
            $this->__cur = null; $this->__key = null; $this->__str = null;
        }
    }
    protected function __more() {}
    public function rewind() { $this->getInnerIterator()->rewind(); $this->__cache = []; $this->__fetch(); }
    public function valid() { return $this->__ok; }
    public function next() { $this->__fetch(); }
    public function current() { return $this->__cur; }
    public function key() { return $this->__key; }
    public function hasNext() { return $this->getInnerIterator()->valid(); }
    public function __toString(): string {
        if ($this->__fl & self::TOSTRING_USE_KEY) { return (string) $this->__key; }
        if ($this->__fl & self::TOSTRING_USE_CURRENT) { return (string) $this->__cur; }
        if (!($this->__fl & (self::CALL_TOSTRING | self::TOSTRING_USE_INNER))) { throw new BadMethodCallException('CachingIterator does not fetch string value (see CachingIterator::__construct)'); }
        return (string) $this->__str;
    }
    private function __full() {
        if (!($this->__fl & self::FULL_CACHE)) { throw new BadMethodCallException(static::class . ' does not use a full cache (see CachingIterator::__construct)'); }
    }
    public function offsetSet($key, $value): void { $this->__full(); $this->__cache[$key] = $value; }
    public function offsetGet(string $key): mixed {
        $this->__full();
        if (!array_key_exists($key, $this->__cache)) { trigger_error('Undefined array key "' . $key . '"', E_USER_WARNING); return null; }
        return $this->__cache[$key];
    }
    public function offsetUnset($key): void { $this->__full(); unset($this->__cache[$key]); }
    public function offsetExists(string $key): bool { $this->__full(); return isset($this->__cache[$key]); }
    public function getCache() { $this->__full(); return $this->__cache; }
    public function getFlags() { return $this->__fl; }
    public function setFlags(int $flags) {
        self::__flagsOk($flags, 'setFlags', 1);
        if (($this->__fl & self::CALL_TOSTRING) && !($flags & self::CALL_TOSTRING)) { throw new InvalidArgumentException('Unsetting flag CALL_TO_STRING is not possible'); }
        if (($this->__fl & self::TOSTRING_USE_INNER) && !($flags & self::TOSTRING_USE_INNER)) { throw new InvalidArgumentException('Unsetting flag TOSTRING_USE_INNER is not possible'); }
        if (($flags & self::FULL_CACHE) && !($this->__fl & self::FULL_CACHE)) { $this->__cache = []; }
        $this->__fl = $flags;
    }
    public function count(): int { $this->__full(); return count($this->__cache); }
}
class RecursiveCachingIterator extends CachingIterator implements RecursiveIterator {
    private $__kids = null;
    public function __construct(RecursiveIterator $iterator, int $flags = self::CALL_TOSTRING) { parent::__construct($iterator, $flags); }
    protected function __more() {
        $it = $this->getInnerIterator();
        $this->__kids = $it->hasChildren() ? new RecursiveCachingIterator($it->getChildren(), $this->getFlags()) : null;
    }
    public function rewind() { $this->__kids = null; parent::rewind(); }
    public function hasChildren() { return $this->__kids !== null; }
    public function getChildren() { return $this->__kids; }
}
// `SplHeap`: the binary heap of spl_heap.c (same sift order, so equal elements leave in Zend's order).
abstract class SplHeap implements Iterator, Countable {
    private $flags = 0; private $isCorrupted = false; private $heap = [];
    private $__lock = false;  // spl_heap.c SPL_HEAP_WRITE_LOCKED: a sift is running
    abstract protected function compare(mixed $value1, mixed $value2): int;
    private function __sound($w = false) {
        if ($this->isCorrupted) { throw new RuntimeException('Heap is corrupted, heap properties are no longer ensured.'); }
        if ($w && $this->__lock) { throw new RuntimeException('Heap cannot be changed when it is already being modified.'); }
    }
    public function insert(mixed $value) {
        $this->__sound(true);
        $i = count($this->heap);
        $this->__lock = true;
        try {
            while ($i > 0) {
                $p = ($i - 1) >> 1;
                if ($this->compare($this->heap[$p], $value) >= 0) { break; }
                $this->heap[$i] = $this->heap[$p];
                $i = $p;
            }
        } catch (Throwable $e) {
            $this->heap[$i] = $value; $this->isCorrupted = true; $this->__lock = false;
            throw $e;
        }
        $this->__lock = false;
        $this->heap[$i] = $value;
        return true;
    }
    private function __deleteTop() {
        $last = array_pop($this->heap);
        $n = count($this->heap);
        if ($n === 0) { return; }
        $i = 0;
        $this->__lock = true;
        try {
            while (true) {
                $j = 2 * $i + 1;
                if ($j >= $n) { break; }
                if ($j + 1 < $n && $this->compare($this->heap[$j + 1], $this->heap[$j]) > 0) { $j += 1; }
                if ($this->compare($last, $this->heap[$j]) >= 0) { break; }
                $this->heap[$i] = $this->heap[$j];
                $i = $j;
            }
        } catch (Throwable $e) {
            $this->heap[$i] = $last; $this->isCorrupted = true; $this->__lock = false;
            throw $e;
        }
        $this->__lock = false;
        $this->heap[$i] = $last;
    }
    public function extract() {
        $this->__sound(true);
        if (!$this->heap) { throw new RuntimeException("Can't extract from an empty heap"); }
        $top = $this->heap[0];
        $this->__deleteTop();
        return $top;
    }
    public function top() {
        $this->__sound();
        if (!$this->heap) { throw new RuntimeException("Can't peek at an empty heap"); }
        return $this->heap[0];
    }
    public function count(): int { return count($this->heap); }
    public function isEmpty() { return !$this->heap; }
    public function isCorrupted() { return $this->isCorrupted; }
    public function recoverFromCorruption() { $this->isCorrupted = false; return true; }
    public function rewind(): void {}
    public function valid(): bool { return (bool) $this->heap; }
    public function current(): mixed { return $this->heap ? $this->heap[0] : null; }
    public function key(): mixed { return count($this->heap) - 1; }
    public function next(): void { $this->__sound(true); if ($this->heap) { $this->__deleteTop(); } }
    private function __hpM() { $m = __spl_members($this); unset($m["\0SplHeap\0flags"], $m["\0SplHeap\0isCorrupted"], $m["\0SplHeap\0heap"]); return $m; }
    // spl_heap.c: [members, ['flags' => 0, 'heap_elements' => [...]]]
    public function __serialize() {
        if ($this->__lock) { throw new RuntimeException('Cannot serialize heap while it is being modified.'); }
        $this->__sound();
        return [$this->__hpM(), ['flags' => $this->flags, 'heap_elements' => $this->heap]];
    }
    public function __unserialize(array $data) {
        if ($this->__lock) { throw new RuntimeException('Heap cannot be changed when it is already being modified.'); }
        $m = $data[0] ?? null; $s = $data[1] ?? null;
        $f = is_array($s) ? ($s['flags'] ?? null) : null; $e = is_array($s) ? ($s['heap_elements'] ?? null) : null;
        if (count($data) !== 2 || !is_array($m) || !is_int($f) || !is_array($e)) { throw new Exception('Invalid serialization data for ' . get_class($this) . ' object'); }
        foreach (__spl_members($this, $m) as $k => $v) { $this->$k = $v; }
        $this->flags = $f;
        foreach ($e as $v) { $this->insert($v); }
    }
    public function __debugInfo() {
        $r = $this->__hpM();
        $r["\0SplHeap\0flags"] = $this->flags; $r["\0SplHeap\0isCorrupted"] = $this->isCorrupted; $r["\0SplHeap\0heap"] = $this->heap;
        return $r;
    }
}
class SplMinHeap extends SplHeap {
    protected function compare(mixed $value1, mixed $value2): int { return $value2 <=> $value1; }
}
class SplMaxHeap extends SplHeap {
    protected function compare(mixed $value1, mixed $value2): int { return $value1 <=> $value2; }
}
// `MultipleIterator`: several iterators stepped together; current()/key() are arrays, one entry per iterator.
class MultipleIterator implements Iterator {
    const MIT_NEED_ANY = 0; const MIT_NEED_ALL = 1; const MIT_KEYS_NUMERIC = 0; const MIT_KEYS_ASSOC = 2;
    private $__its = []; private $__fl;
    public function __construct(int $flags = MultipleIterator::MIT_NEED_ALL | MultipleIterator::MIT_KEYS_NUMERIC) { $this->__fl = $flags; }
    public function getFlags() { return $this->__fl; }
    public function setFlags(int $flags) { $this->__fl = $flags; }
    public function attachIterator(Iterator $iterator, string|int|null $info = null) {
        foreach ($this->__its as $k => $pair) {
            if ($pair[0] === $iterator) { $this->__its[$k][1] = $info; return; }
            if ($info !== null && $pair[1] === $info) { throw new InvalidArgumentException('Key duplication error'); }
        }
        $this->__its[] = [$iterator, $info];
    }
    public function detachIterator(Iterator $iterator) {
        foreach ($this->__its as $k => $pair) {
            if ($pair[0] === $iterator) { unset($this->__its[$k]); $this->__its = array_values($this->__its); return; }
        }
    }
    public function containsIterator(Iterator $iterator) {
        foreach ($this->__its as $pair) { if ($pair[0] === $iterator) { return true; } }
        return false;
    }
    public function countIterators() { return count($this->__its); }
    public function __debugInfo() { $r = []; foreach ($this->__its as $pair) { $r[] = ['obj' => $pair[0], 'inf' => $pair[1]]; } return ["\0SplObjectStorage\0storage" => $r]; } // (lot 91)
    public function rewind(): void { foreach ($this->__its as $pair) { $pair[0]->rewind(); } }
    public function valid(): bool {
        if (!$this->__its) { return false; }
        $all = (bool) ($this->__fl & self::MIT_NEED_ALL);
        foreach ($this->__its as $pair) {
            if ($pair[0]->valid()) { if (!$all) { return true; } } elseif ($all) { return false; }
        }
        return $all;
    }
    public function next(): void { foreach ($this->__its as $pair) { $pair[0]->next(); } }
    private function __row($what) {
        if (!$this->__its) { throw new RuntimeException("Called $what() on an invalid iterator"); }
        $row = [];
        foreach ($this->__its as $pair) {
            if ($pair[0]->valid()) {
                $v = $what === 'current' ? $pair[0]->current() : $pair[0]->key();
            } elseif ($this->__fl & self::MIT_NEED_ALL) {
                throw new RuntimeException("Called $what() with non valid sub iterator");
            } else {
                $v = null;
            }
            if ($this->__fl & self::MIT_KEYS_ASSOC) {
                if ($pair[1] === null) { throw new InvalidArgumentException('Sub-Iterator is associated with NULL'); }
                $row[$pair[1]] = $v;
            } else {
                $row[] = $v;
            }
        }
        return $row;
    }
    public function current(): mixed { return $this->__row('current'); }
    public function key(): mixed { return $this->__row('key'); }
}
// (S-195 lot 73) GlobIterator: a FilesystemIterator over glob() instead of a directory.
class GlobIterator extends FilesystemIterator implements Countable {
    private $__gpaths = [];
    private $__gpos = 0;
    private $__gflags;
    public function __construct(...$a) {
        if (count($a) < 1) { throw new ArgumentCountError('GlobIterator::__construct() expects at least 1 argument, 0 given'); }
        $a = array_values($a);
        $this->__gflags = $a[1] ?? 0;
        $g = glob($a[0]);
        $this->__gpaths = $g === false ? [] : $g;
        $this->__gsync();
    }
    private function __gsync() { if ($this->__gpos < count($this->__gpaths)) { $this->__path = $this->__gpaths[$this->__gpos]; } }
    public function count(): int { if ($this->__gflags === null) { throw new Error('GlobIterator is not initialized'); } return count($this->__gpaths); }
    public function rewind(): void { $this->__gpos = 0; $this->__gsync(); }
    public function valid(): bool { return $this->__gpos < count($this->__gpaths); }
    public function next(): void { $this->__gpos++; $this->__gsync(); }
    public function seek($offset): void { $this->__gpos = $offset; $this->__gsync(); }
    public function key(): mixed { $p = $this->__gpaths[$this->__gpos]; return ($this->__gflags & self::KEY_AS_FILENAME) === self::KEY_AS_FILENAME ? basename($p) : $p; }
    public function current(): mixed {
        $p = $this->__gpaths[$this->__gpos];
        if (($this->__gflags & self::CURRENT_AS_PATHNAME) === self::CURRENT_AS_PATHNAME) { return $p; }
        if (($this->__gflags & self::CURRENT_AS_SELF) === self::CURRENT_AS_SELF) { return $this; }
        return new SplFileInfo($p);
    }
    public function isDot(): bool { return false; }
    public function getFlags() { return $this->__gflags; }
    public function setFlags($flags) { $this->__gflags = $flags; }
}
