// (segmento del prelude — concatenato via include_str! in lower/mod.rs;
//  NIENTE <?php qui: il tag di apertura vive solo in core.php)
// The directory OOP surface: dir()/getdir() return a Directory whose read()/
// rewind()/close() delegate to the procedural readdir/rewinddir/closedir over a
// stored opendir() handle. Property order (path, handle) and the exposed handle
// resource match the internal class var_dump byte-for-byte.
final class Directory {
    public readonly string $path;
    public readonly mixed $handle;
    // dir()'s constructor path (readonly properties initialise in class scope).
    public static function __open($path, $handle) { $d = new Directory(); $d->path = $path; $d->handle = $handle; return $d; }
    public function read(): string|false { return readdir($this->handle); }
    public function rewind(): void { rewinddir($this->handle); }
    public function close(): void { closedir($this->handle); }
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
    private function __advance() {
        while ($this->__it->valid()) {
            $v = $this->__it->current();
            $subject = ($this->__flags & self::USE_KEY) === self::USE_KEY ? $this->__it->key() : $v;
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
    public function __construct($path) { $this->__path = $path; }
    public function getPathname() { return $this->__path; }
    public function isDir() { return is_dir($this->__path); }
    public function isFile() { return is_file($this->__path); }
    public function isLink() { return is_link($this->__path); }
    public function getFilename() { return basename($this->__path); }
    public function getBasename($suffix = '') { return basename($this->__path, $suffix); }
    public function getPath() { return dirname($this->__path); }
    public function getRealPath() { return realpath($this->__path); }
    public function getSize() { return filesize($this->__path); }
    public function getPerms() { return fileperms($this->__path); }
    public function getMTime() { return filemtime($this->__path); }
    public function isReadable() { return is_readable($this->__path); }
    public function isWritable() { return is_writable($this->__path); }
    public function getExtension() {
        $f = basename($this->__path);
        $p = strrpos($f, '.');
        return $p === false || $p === 0 ? '' : substr($f, $p + 1);
    }
    public function __toString() { return $this->__path; }
}
// SplFileObject / SplTempFileObject: the SPL file-handle layer over the fopen
// family (symfony BinaryFileResponse streams responses through them). Modelled:
// construction, the f* passthroughs, eof/rewind, fstat. Residues: the
// line-iterator protocol (current/next/key/valid, READ_CSV and friends), the
// $useIncludePath/$context constructor args, flock's by-ref $wouldBlock.
// Line iteration mirrors spl_directory.c (8.5): the current line is read
// lazily by current() (or eagerly under READ_AHEAD), key() is a counter that
// next()/fgets() advance, valid() is !eof (so a trailing newline yields a
// final "" line), seek() = rewind + N silent reads. READ_CSV parses the record
// from the line's start with fgetcsv (it may span physical lines).
class SplFileObject extends SplFileInfo implements RecursiveIterator, SeekableIterator {
    const DROP_NEW_LINE = 1; const READ_AHEAD = 2; const SKIP_EMPTY = 4; const READ_CSV = 8;
    protected $__fh;
    private $__sfline = null;
    private $__sfzv = null;
    private $__sfnum = 0;
    private $__sfflags = 0;
    private $__sfmax = 0;
    private $__sfcsv = [',', '"', '\\'];
    public function __construct($filename, $mode = 'r') {
        parent::__construct($filename);
        $h = @fopen($filename, $mode);
        if ($h === false) {
            throw new RuntimeException("SplFileObject::__construct($filename): Failed to open stream: No such file or directory");
        }
        $this->__fh = $h;
    }
    private function __sffree() { $this->__sfline = null; $this->__sfzv = null; }
    private function __sfreadex($silent, $add, $csv) {
        $this->__sffree();
        if (feof($this->__fh)) {
            if (!$silent) { throw new RuntimeException("Cannot read from file " . $this->__path); }
            return false;
        }
        $buf = $this->__sfmax > 0 ? fgets($this->__fh, $this->__sfmax + 1) : fgets($this->__fh);
        if ($buf === false) {
            $buf = '';
        } elseif (!$csv && ($this->__sfflags & 1) && substr($buf, -1) === "\n") {
            $buf = substr($buf, 0, -1);
            if (substr($buf, -1) === "\r") { $buf = substr($buf, 0, -1); }
        }
        $this->__sfline = $buf;
        $this->__sfnum += $add;
        return true;
    }
    private function __sfread($silent, $csv) { return $this->__sfreadex($silent, $this->__sfline !== null ? 1 : 0, $csv); }
    private function __sfempty() {
        $l = $this->__sfline;
        return $l === '' || (($this->__sfflags & 9) === 9 && ($l === "\n" || $l === "\r\n"));
    }
    private function __sfcsvread($silent, $d, $e, $esc) {
        do {
            $pos = ftell($this->__fh);
            if (!$this->__sfread($silent, true)) { return false; }
        } while ($this->__sfempty() && ($this->__sfflags & 4));
        $values = null;
        if ($this->__sfline !== '' && $pos !== false && fseek($this->__fh, $pos) === 0) {
            $values = fgetcsv($this->__fh, 0, $d, $e, $esc);
        }
        $this->__sfzv = is_array($values) ? $values : [null];
        return true;
    }
    private function __sfreadlineex($silent) {
        if ($this->__sfflags & 8) { return $this->__sfcsvread($silent, $this->__sfcsv[0], $this->__sfcsv[1], $this->__sfcsv[2]); }
        return $this->__sfread($silent, false);
    }
    private function __sfreadline($silent) {
        $ok = $this->__sfreadlineex($silent);
        while (($this->__sfflags & 4) && $ok && $this->__sfempty()) {
            $this->__sffree();
            $ok = $this->__sfreadlineex($silent);
        }
        return $ok;
    }
    private function __sfrewind() {
        if (!rewind($this->__fh)) { throw new RuntimeException("Cannot rewind file " . $this->__path); }
        $this->__sffree();
        $this->__sfnum = 0;
        if ($this->__sfflags & 2) { $this->__sfreadline(true); }
    }
    public function rewind(): void { $this->__sfrewind(); }
    public function valid(): bool {
        if ($this->__sfflags & 2) { return $this->__sfline !== null || $this->__sfzv !== null; }
        return !feof($this->__fh);
    }
    public function current(): string|array|false {
        if ($this->__sfline === null && $this->__sfzv === null) { $this->__sfreadline(true); }
        if ($this->__sfline !== null && (!($this->__sfflags & 8) || $this->__sfzv === null)) { return $this->__sfline; }
        if ($this->__sfzv !== null) { return $this->__sfzv; }
        return false;
    }
    public function key(): int { return $this->__sfnum; }
    public function next(): void {
        $this->__sffree();
        if ($this->__sfflags & 2) { $this->__sfreadline(true); }
        $this->__sfnum++;
    }
    public function seek(int $line): void {
        if ($line < 0) { throw new ValueError('SplFileObject::seek(): Argument #1 ($line) must be greater than or equal to 0'); }
        $this->__sfrewind();
        for ($i = 0; $i < $line; $i++) {
            if (!$this->__sfreadline(true)) { return; }
        }
        if ($line > 0 && !($this->__sfflags & 2)) {
            $this->__sfnum++;
            $this->__sffree();
        }
    }
    public function fgets(): string { $this->__sfreadex(false, 1, false); return $this->__sfline; }
    public function getCurrentLine(): string { return $this->fgets(); }
    public function __toString(): string { return (string) $this->current(); }
    public function fgetcsv(?string $separator = null, ?string $enclosure = null, ?string $escape = null): array|false {
        if (!$this->__sfcsvread(true, $separator ?? $this->__sfcsv[0], $enclosure ?? $this->__sfcsv[1], $escape ?? $this->__sfcsv[2])) { return false; }
        return $this->__sfzv;
    }
    public function setCsvControl(string $separator = ",", string $enclosure = "\"", string $escape = "\\"): void { $this->__sfcsv = [$separator, $enclosure, $escape]; }
    public function getCsvControl(): array { return $this->__sfcsv; }
    public function setFlags(int $flags): void { $this->__sfflags = $flags; }
    public function getFlags(): int { return $this->__sfflags; }
    public function setMaxLineLen(int $maxLength): void {
        if ($maxLength < 0) { throw new ValueError('SplFileObject::setMaxLineLen(): Argument #1 ($maxLength) must be greater than or equal to 0'); }
        $this->__sfmax = $maxLength;
    }
    public function getMaxLineLen(): int { return $this->__sfmax; }
    public function hasChildren(): bool { return false; }
    public function getChildren(): ?RecursiveIterator { return null; }
    // A stream URI keeps its full spelling (oracle: getFilename() on
    // "php://temp" is "php://temp", not basename's "temp").
    public function getFilename() { return strpos($this->__path, '://') !== false ? $this->__path : parent::getFilename(); }
    public function fread($length) { return fread($this->__fh, $length); }
    public function fwrite($data, $length = null) { return $length === null ? fwrite($this->__fh, $data) : fwrite($this->__fh, $data, $length); }
    public function fgetc() { $this->__sffree(); $c = fgetc($this->__fh); if ($c === "\n") { $this->__sfnum++; } return $c; }
    public function fseek($offset, $whence = SEEK_SET) { return fseek($this->__fh, $offset, $whence); }
    public function ftell() { return ftell($this->__fh); }
    public function eof() { return feof($this->__fh); }
    public function fpassthru() { return fpassthru($this->__fh); }
    public function fstat() { return fstat($this->__fh); }
    public function ftruncate($size) { return ftruncate($this->__fh, $size); }
    public function fflush() { return fflush($this->__fh); }
    public function flock($operation) { return flock($this->__fh, $operation); }
}
class SplTempFileObject extends SplFileObject {
    public function __construct($maxMemory = 2097152) {
        parent::__construct('php://temp', 'w+b');
    }
}
// FilesystemIterator: DirectoryIterator with flag-shaped key()/current() and
// (by default) dot entries skipped. Oracle-pinned on 8.5: SKIP_DOTS is in the
// DEFAULT flags but an explicit flags argument without it DOES surface `.`/`..`
// (Symfony Filesystem::remove spreads `[...new FilesystemIterator($dir, ...)]`).
// Own private state: DirectoryIterator's fields are private (name-mangled).
class FilesystemIterator extends DirectoryIterator {
    const CURRENT_AS_FILEINFO = 0; const CURRENT_AS_PATHNAME = 32; const CURRENT_AS_SELF = 16;
    const KEY_AS_PATHNAME = 0; const KEY_AS_FILENAME = 256;
    const FOLLOW_SYMLINKS = 512; const NEW_CURRENT_AND_KEY = 256;
    const SKIP_DOTS = 4096; const UNIX_PATHS = 8192;
    private $__fsdir;
    private $__fsnames = [];
    private $__fspos = 0;
    private $__fsflags;
    // Default = KEY_AS_PATHNAME | CURRENT_AS_FILEINFO | SKIP_DOTS.
    private $__fsfull = null; // GlobIterator: full path per entry
    protected function __fsCount() { return count($this->__fsnames); }
    public function __construct($directory, $flags = 4096) {
        if ($this instanceof GlobIterator) {
            // php_glob_stream: sorted glob() matches, no directory check.
            SplFileInfo::__construct($directory);
            $this->__fsflags = $flags;
            $this->__fsfull = glob(str_starts_with($directory, 'glob://') ? substr($directory, 7) : $directory) ?: [];
            $this->__fsnames = array_map('basename', $this->__fsfull);
            $this->__fsdir = dirname($directory);
            $this->__fssync();
            return;
        }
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
    private function __fscur() { return $this->__fsfull !== null ? $this->__fsfull[$this->__fspos] : $this->__fsdir . '/' . $this->__fsnames[$this->__fspos]; }
    private function __fssync() {
        if ($this->__fspos < count($this->__fsnames)) { $this->__path = $this->__fscur(); }
    }
    public function rewind(): void { $this->__fspos = 0; $this->__fssync(); }
    public function valid(): bool { return $this->__fspos < count($this->__fsnames); }
    public function next(): void { $this->__fspos++; $this->__fssync(); }
    public function seek($offset): void { $this->__fspos = $offset; $this->__fssync(); }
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
    public function getFlags() { return $this->__fsflags; }
    public function setFlags($flags) { $this->__fsflags = $flags; }
}
class GlobIterator extends FilesystemIterator implements Countable {
    public function __construct(string $pattern, int $flags = FilesystemIterator::KEY_AS_PATHNAME | FilesystemIterator::CURRENT_AS_FILEINFO) { parent::__construct($pattern, $flags); }
    public function count(): int { return $this->__fsCount(); }
}
function spl_classes(): array {
    $l = explode(',', 'AppendIterator,ArrayIterator,ArrayObject,BadFunctionCallException,BadMethodCallException,CachingIterator,CallbackFilterIterator,DirectoryIterator,DomainException,EmptyIterator,FilesystemIterator,FilterIterator,GlobIterator,InfiniteIterator,InvalidArgumentException,IteratorIterator,LengthException,LimitIterator,LogicException,MultipleIterator,NoRewindIterator,OuterIterator,OutOfBoundsException,OutOfRangeException,OverflowException,ParentIterator,RangeException,RecursiveArrayIterator,RecursiveCachingIterator,RecursiveCallbackFilterIterator,RecursiveDirectoryIterator,RecursiveFilterIterator,RecursiveIterator,RecursiveIteratorIterator,RecursiveRegexIterator,RecursiveTreeIterator,RegexIterator,RuntimeException,SeekableIterator,SplDoublyLinkedList,SplFileInfo,SplFileObject,SplFixedArray,SplHeap,SplMinHeap,SplMaxHeap,SplObjectStorage,SplObserver,SplPriorityQueue,SplQueue,SplStack,SplSubject,SplTempFileObject,UnderflowException,UnexpectedValueException');
    return array_combine($l, $l);
}
// DirectoryIterator (flat, dots included): the native iterator is the current
// entry, like RecursiveDirectoryIterator below (Symfony Console's completion
// command scans /etc/bash_completion.d with it).
class DirectoryIterator extends SplFileInfo implements SeekableIterator {
    private $__dir;
    private $__names = [];
    private $__pos = 0;
    public function __construct($directory) {
        parent::__construct($directory);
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
    public function rewind(): void { $this->__pos = 0; $this->__disync(); }
    public function valid(): bool { return $this->__pos < count($this->__names); }
    public function next(): void { $this->__pos++; $this->__disync(); }
    public function seek($offset): void { $this->__pos = $offset; $this->__disync(); }
    public function key(): mixed { return $this->__pos; }
    public function current(): mixed { return $this; }
    public function isDot(): bool {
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
// spl_iterators.c's RecursiveIteratorIterator: a LAZY walk over a stack of
// sub-iterators, one state per level (0 NEXT, 1 TEST, 2 SELF, 3 CHILD,
// 4 START), with the overridable hooks (callHasChildren, callGetChildren,
// beginChildren, endChildren, nextElement, beginIteration, endIteration)
// called where Zend calls them. Unknown methods forward to the current
// sub-iterator (getSubPathname() on a RecursiveDirectoryIterator walk).
class RecursiveIteratorIterator implements OuterIterator {
    const LEAVES_ONLY = 0; const SELF_FIRST = 1; const CHILD_FIRST = 2; const CATCH_GET_CHILD = 16;
    private $__its = [];
    private $__st = [];
    private $__lvl = 0;
    private $__mode = 0;
    private $__rflags = 0;
    private $__maxDepth = -1;
    private $__inIter = false;
    public function __construct(Traversable $iterator, int $mode = self::LEAVES_ONLY, int $flags = 0) {
        if ($iterator instanceof IteratorAggregate) { $iterator = $iterator->getIterator(); }
        if (!($iterator instanceof RecursiveIterator)) {
            throw new InvalidArgumentException('An instance of RecursiveIterator or IteratorAggregate creating it is required');
        }
        $this->__its = [$iterator];
        $this->__st = [4];
        $this->__mode = $mode;
        $this->__rflags = $flags;
    }
    private function __riCaught(Throwable $e): void {
        if (!($this->__rflags & self::CATCH_GET_CHILD)) { throw $e; }
    }
    private function __riForward(): void {
        while (true) {
            $l = $this->__lvl;
            $it = $this->__its[$l];
            switch ($this->__st[$l]) {
                case 0:
                    try { $it->next(); } catch (Throwable $e) { $this->__riCaught($e); }
                    // fallthrough
                case 4:
                    if (!$it->valid()) { break; }
                    $this->__st[$l] = 1;
                    // fallthrough
                case 1:
                    try { $has = $this->callHasChildren(); } catch (Throwable $e) { $this->__st[$l] = 0; $this->__riCaught($e); $has = null; }
                    if ($has !== null && $has) {
                        if ($this->__maxDepth === -1 || $this->__maxDepth > $l) {
                            if ($this->__mode === self::LEAVES_ONLY || $this->__mode === self::CHILD_FIRST) { $this->__st[$l] = 3; continue 2; }
                            if ($this->__mode === self::SELF_FIRST) { $this->__st[$l] = 2; continue 2; }
                        } elseif ($this->__mode === self::LEAVES_ONLY) {
                            $this->__st[$l] = 0;
                            continue 2;
                        }
                    }
                    try { $this->nextElement(); } catch (Throwable $e) { $this->__st[$l] = 0; $this->__riCaught($e); }
                    $this->__st[$l] = 0;
                    return;
                case 2:
                    if ($this->__mode === self::SELF_FIRST || $this->__mode === self::CHILD_FIRST) { $this->nextElement(); }
                    $this->__st[$l] = $this->__mode === self::SELF_FIRST ? 3 : 0;
                    return;
                case 3:
                    try { $child = $this->callGetChildren(); } catch (Throwable $e) { $this->__riCaught($e); $this->__st[$l] = 0; continue 2; }
                    if (!($child instanceof RecursiveIterator)) {
                        throw new UnexpectedValueException('Objects returned by RecursiveIterator::getChildren() must implement RecursiveIterator');
                    }
                    $this->__st[$l] = $this->__mode === self::CHILD_FIRST ? 2 : 0;
                    $this->__lvl = ++$l;
                    $this->__its[$l] = $child;
                    $this->__st[$l] = 4;
                    $child->rewind();
                    try { $this->beginChildren(); } catch (Throwable $e) { $this->__riCaught($e); }
                    continue 2;
            }
            // No more elements on this level.
            if ($l === 0) { return; }
            try { $this->endChildren(); } catch (Throwable $e) { $this->__riCaught($e); }
            if ($this->__lvl > 0 && $this->__its[$this->__lvl] === $it) {
                unset($this->__its[$this->__lvl], $this->__st[$this->__lvl]);
                $this->__lvl--;
            }
        }
    }
    public function rewind(): void {
        while ($this->__lvl > 0) {
            unset($this->__its[$this->__lvl], $this->__st[$this->__lvl]);
            $this->__lvl--;
            $this->endChildren();
        }
        $this->__st = [4];
        $this->__its[0]->rewind();
        if (!$this->__inIter) { $this->beginIteration(); }
        $this->__inIter = true;
        $this->__riForward();
    }
    public function valid(): bool {
        for ($l = $this->__lvl; $l >= 0; $l--) {
            if ($this->__its[$l]->valid()) { return true; }
        }
        if ($this->__inIter) { $this->endIteration(); }
        $this->__inIter = false;
        return false;
    }
    public function key(): mixed { return $this->__its[$this->__lvl]->key(); }
    public function current(): mixed { return $this->__its[$this->__lvl]->current(); }
    public function next(): void { $this->__riForward(); }
    public function getDepth(): int { return $this->__lvl; }
    public function getSubIterator(?int $level = null): ?RecursiveIterator {
        if ($level === null) { $level = $this->__lvl; } elseif ($level < 0 || $level > $this->__lvl) { return null; }
        return $this->__its[$level];
    }
    public function getInnerIterator(): RecursiveIterator { return $this->__its[$this->__lvl]; }
    public function beginIteration() {}
    public function endIteration() {}
    public function callHasChildren() { return $this->__its[$this->__lvl]->hasChildren(); }
    public function callGetChildren() { return $this->__its[$this->__lvl]->getChildren(); }
    public function beginChildren() {}
    public function endChildren() {}
    public function nextElement() {}
    public function setMaxDepth(int $maxDepth = -1): void {
        if ($maxDepth < -1) { throw new ValueError('RecursiveIteratorIterator::setMaxDepth(): Argument #1 ($maxDepth) must be greater than or equal to -1'); }
        $this->__maxDepth = $maxDepth;
    }
    public function getMaxDepth(): int|false { return $this->__maxDepth === -1 ? false : $this->__maxDepth; }
    public function __call($name, $args) {
        $it = $this->__its[$this->__lvl];
        if (!method_exists($it, $name)) { throw new Error('Call to undefined method ' . static::class . '::' . $name . '()'); }
        return $it->$name(...$args);
    }
}
// SplDoublyLinkedList family (Composer's dependency solver: SplQueue work
// queues, RuleWatchChain extends the list and removes mid-iteration). Backed by
// a plain array kept dense via array_splice; the iteration cursor is a plain
// index that runs bottom-up (FIFO) or top-down (LIFO). Offsets index from the
// iteration head: $stack[0] is the most recently pushed element (oracle).
class SplDoublyLinkedList implements Iterator, Countable, ArrayAccess, Serializable {
    const IT_MODE_LIFO = 2;
    const IT_MODE_FIFO = 0;
    const IT_MODE_DELETE = 1;
    const IT_MODE_KEEP = 0;
    protected $__items = [];
    protected $__pos = 0;
    protected $__mode = 0; // FIFO|KEEP; SplStack flips to LIFO
    // `__serialize` shape of spl_dllist.c: [flags, items, members].
    public function __serialize(): array {
        $m = get_object_vars($this);
        unset($m['__items'], $m['__pos'], $m['__mode']);
        return [$this->__mode | ($this instanceof SplQueue || $this instanceof SplStack ? 4 : 0), $this->__items, $m];
    }
    public function __unserialize(array $data): void {
        $this->__mode = ((int)($data[0] ?? 0)) & 3;
        $this->__items = array_values((array)($data[1] ?? []));
        foreach ($data[2] ?? [] as $k => $v) { $this->$k = $v; }
    }
    // Serializable (spl_dllist.c): `i:<flags>;` then `:<value>` per element.
    public function serialize() {
        $out = 'i:' . ($this->__mode | ($this instanceof SplQueue || $this instanceof SplStack ? 4 : 0)) . ';';
        foreach ($this->__items as $v) { $out .= ':' . serialize($v); }
        return $out;
    }
    public function unserialize($data) {
        if (!preg_match('/^i:(\d+);/', $data, $m)) { throw new UnexpectedValueException('Error at offset 0 of ' . strlen($data) . ' bytes'); }
        $this->__mode = ((int)$m[1]) & 3; $this->__items = []; $o = strlen($m[0]);
        while ($o < strlen($data)) {
            $r = $data[$o] === ':' ? __unserialize_prefix($data, $o + 1) : false;
            if ($r === false) { throw new UnexpectedValueException("Error at offset $o of " . strlen($data) . ' bytes'); }
            $this->__items[] = $r[0]; $o = $r[1];
        }
    }
    private function __lifo() { return ($this->__mode & self::IT_MODE_LIFO) === self::IT_MODE_LIFO; }
    private function __real($index, $method) {
        $n = count($this->__items);
        $i = (int)$index;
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
    public function setIteratorMode($mode) { $this->__mode = (int)$mode; }
    public function getIteratorMode() { return $this->__mode; }
    public function toArray() { return $this->__items; }
    // spl_dllist_object_get_debug_info: the iterator flags (SplStack/SplQueue
    // carry the fixed-mode bit 4) and the elements in list order.
    public function __debugInfo() {
        $fix = ($this instanceof SplStack || $this instanceof SplQueue) ? 4 : 0;
        return ["\0SplDoublyLinkedList\0flags" => $this->__mode | $fix, "\0SplDoublyLinkedList\0dllist" => $this->__items];
    }
    public function rewind(): void { $this->__pos = $this->__lifo() ? count($this->__items) - 1 : 0; }
    public function valid(): bool { return $this->__pos >= 0 && $this->__pos < count($this->__items); }
    public function current(): mixed { return $this->valid() ? $this->__items[$this->__pos] : null; }
    public function key(): mixed { return $this->__pos; }
    public function next(): void {
        if ($this->__lifo()) {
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
    public function prev(): void { if ($this->__lifo()) { $this->__pos++; } else { $this->__pos--; } }
    public function offsetExists($index): bool {
        $n = count($this->__items);
        $i = (int)$index;
        return $i >= 0 && $i < $n;
    }
    public function offsetGet($index): mixed { return $this->__items[$this->__real($index, "offsetGet")]; }
    public function offsetSet($index, $value): void {
        if ($index === null) { $this->__items[] = $value; return; }
        $this->__items[$this->__real($index, "offsetSet")] = $value;
    }
    public function offsetUnset($index): void {
        array_splice($this->__items, $this->__real($index, "offsetUnset"), 1);
    }
    public function add($index, $value) {
        $n = count($this->__items);
        $i = (int)$index;
        if ($i < 0 || $i > $n) {
            throw new OutOfRangeException("SplDoublyLinkedList::add(): Argument #1 (\$index) is out of range");
        }
        array_splice($this->__items, $i, 0, [$value]);
    }
}
class SplQueue extends SplDoublyLinkedList {
    public function enqueue($value) { $this->push($value); }
    public function dequeue() { return $this->shift(); }
}
class SplStack extends SplDoublyLinkedList {
    protected $__mode = 2; // IT_MODE_LIFO | IT_MODE_KEEP
}
// `SplPriorityQueue`: a max-heap keyed by an arbitrary $priority (Symfony's
// DecoratorServicePass inserts [$priority, --$seq] array priorities). The
// sift order replicates spl_heap.c exactly so equal-priority extraction
// matches PHP byte-for-byte. Iteration is destructive, as in ext/spl.
class SplPriorityQueue implements Iterator, Countable {
    const EXTR_DATA = 1;
    const EXTR_PRIORITY = 2;
    const EXTR_BOTH = 3;
    private $__h = [];  // binary heap of [data, priority]
    private $__flags = self::EXTR_DATA;
    public function compare($priority1, $priority2) {
        return $priority1 <=> $priority2;
    }
    // spl_ptr_heap_insert: sift up while the parent compares strictly smaller.
    public function insert($value, $priority) {
        $node = [$value, $priority];
        $i = count($this->__h);
        $this->__h[] = $node;
        while ($i > 0) {
            $p = ($i - 1) >> 1;
            if ($this->compare($this->__h[$p][1], $priority) < 0) {
                $this->__h[$i] = $this->__h[$p];
                $i = $p;
            } else {
                break;
            }
        }
        $this->__h[$i] = $node;
        return true;
    }
    public function extract() {
        if (!$this->__h) { throw new RuntimeException("Can't extract from an empty heap"); }
        $top = $this->__shape($this->__h[0]);
        $this->__deleteTop();
        return $top;
    }
    public function top() {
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
        while (true) {
            $j = 2 * $i + 1;
            if ($j >= $n) { break; }
            if ($j + 1 < $n && $this->compare($this->__h[$j + 1][1], $this->__h[$j][1]) > 0) { $j += 1; }
            if ($this->compare($last[1], $this->__h[$j][1]) >= 0) { break; }
            $this->__h[$i] = $this->__h[$j];
            $i = $j;
        }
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
    public function isCorrupted() { return false; }
    public function recoverFromCorruption() { return true; }
    // Destructive iteration: `next()` drops the current top; `key()` is the
    // remaining count - 1 (counts down to 0); a drained queue reports
    // current() NULL / key() -1 with no error (oracle-pinned).
    public function rewind(): void {}
    public function valid(): bool { return (bool) $this->__h; }
    public function current() { return $this->__h ? $this->__shape($this->__h[0]) : null; }
    public function key() { return count($this->__h) - 1; }
    public function next(): void { if ($this->__h) { $this->__deleteTop(); } }
}
// `SplHeap` / `SplMinHeap` / `SplMaxHeap`: same spl_heap.c sift order as
// SplPriorityQueue above, ordered by the (overridable) `compare($a, $b)` —
// the root is the element that compares greatest. Iteration is destructive.
abstract class SplHeap implements Iterator, Countable {
    private $__h = [];
    abstract protected function compare($value1, $value2);
    public function insert($value) {
        $i = count($this->__h);
        $this->__h[] = $value;
        while ($i > 0) {
            $p = ($i - 1) >> 1;
            if ($this->compare($this->__h[$p], $value) < 0) { $this->__h[$i] = $this->__h[$p]; $i = $p; } else { break; }
        }
        $this->__h[$i] = $value;
        return true;
    }
    public function extract() {
        if (!$this->__h) { throw new RuntimeException("Can't extract from an empty heap"); }
        $top = $this->__h[0];
        $this->__deleteTop();
        return $top;
    }
    public function top() {
        if (!$this->__h) { throw new RuntimeException("Can't peek at an empty heap"); }
        return $this->__h[0];
    }
    private function __deleteTop() {
        $last = array_pop($this->__h);
        $n = count($this->__h);
        if ($n === 0) { return; }
        $i = 0;
        while (true) {
            $j = 2 * $i + 1;
            if ($j >= $n) { break; }
            if ($j + 1 < $n && $this->compare($this->__h[$j + 1], $this->__h[$j]) > 0) { $j += 1; }
            if ($this->compare($last, $this->__h[$j]) >= 0) { break; }
            $this->__h[$i] = $this->__h[$j];
            $i = $j;
        }
        $this->__h[$i] = $last;
    }
    public function count(): int { return count($this->__h); }
    public function isEmpty() { return !$this->__h; }
    public function isCorrupted() { return false; }
    public function recoverFromCorruption() { return true; }
    public function rewind(): void {}
    public function valid(): bool { return (bool) $this->__h; }
    public function current() { return $this->__h ? $this->__h[0] : null; }
    public function key() { return count($this->__h) - 1; }
    public function next(): void { if ($this->__h) { $this->__deleteTop(); } }
}
class SplMinHeap extends SplHeap {
    protected function compare($value1, $value2) { return $value2 <=> $value1; }
}
class SplMaxHeap extends SplHeap {
    protected function compare($value1, $value2) { return $value1 <=> $value2; }
}
class SplObjectStorage implements Countable, SeekableIterator, Serializable, ArrayAccess {
    private $__objs = [];  // spl_object_id => object (strong ref, as ext/spl)
    private $__data = [];  // spl_object_id => attached info
    private $__pos = 0;
    private $__ids = [];   // iteration snapshot (rewind)
    // `__serialize` shape of spl_observer.c: [[obj, info, ...], members].
    public function __serialize(): array {
        $flat = [];
        foreach ($this->__objs as $id => $o) { $flat[] = $o; $flat[] = $this->__data[$id]; }
        $m = get_object_vars($this);
        unset($m['__objs'], $m['__data'], $m['__pos'], $m['__ids']);
        return [$flat, $m];
    }
    public function __unserialize(array $data): void {
        $flat = array_values((array)($data[0] ?? []));
        for ($i = 0; $i + 1 < count($flat); $i += 2) { $this->__attach($flat[$i], $flat[$i + 1]); }
        foreach ($data[1] ?? [] as $k => $v) { $this->$k = $v; }
    }
    // Serializable (spl_observer.c): `x:i:<n>` then `;<obj>,<info>` per entry, `;m:<members>`.
    public function serialize() {
        $out = 'x:i:' . count($this->__objs);
        foreach ($this->__objs as $id => $o) { $out .= ';' . serialize($o) . ',' . serialize($this->__data[$id]); }
        $m = get_object_vars($this);
        unset($m['__objs'], $m['__data'], $m['__pos'], $m['__ids']);
        return $out . ';m:' . serialize($m);
    }
    public function unserialize($data) {
        $bad = 'Error at offset %d of ' . strlen($data) . ' bytes';
        if (!preg_match('/^x:i:(\d+)/', $data, $m)) { throw new UnexpectedValueException(sprintf($bad, 0)); }
        $o = strlen($m[0]);
        for ($n = (int)$m[1]; $n > 0; $n--) {
            $r = ($data[$o] ?? '') === ';' ? __unserialize_prefix($data, $o + 1) : false;
            if ($r === false || !is_object($r[0]) || ($data[$r[1]] ?? '') !== ',') { throw new UnexpectedValueException(sprintf($bad, $o)); }
            $i = __unserialize_prefix($data, $r[1] + 1);
            if ($i === false) { throw new UnexpectedValueException(sprintf($bad, $r[1])); }
            $this->__attach($r[0], $i[0]); $o = $i[1];
        }
        $r = substr($data, $o, 3) === ';m:' ? __unserialize_prefix($data, $o + 3) : false;
        if ($r === false || !is_array($r[0])) { throw new UnexpectedValueException(sprintf($bad, $o)); }
        foreach ($r[0] as $k => $v) { $this->$k = $v; }
    }
    private function __attach($object, $info) {
        $id = spl_object_id($object);
        $this->__objs[$id] = $object;
        $this->__data[$id] = $info;
    }
    public function attach($object, $info = null) {
        __deprecated_from_caller('Method SplObjectStorage::attach() is deprecated since 8.5, use method SplObjectStorage::offsetSet() instead');
        $this->__attach($object, $info);
    }
    public function detach($object) {
        __deprecated_from_caller('Method SplObjectStorage::detach() is deprecated since 8.5, use method SplObjectStorage::offsetUnset() instead');
        $id = spl_object_id($object);
        unset($this->__objs[$id], $this->__data[$id]);
    }
    public function contains($object) {
        __deprecated_from_caller('Method SplObjectStorage::contains() is deprecated since 8.5, use method SplObjectStorage::offsetExists() instead');
        return isset($this->__objs[spl_object_id($object)]);
    }
    public function addAll($storage) {
        foreach ($storage->__objs as $id => $obj) {
            $this->__objs[$id] = $obj;
            $this->__data[$id] = $storage->__data[$id];
        }
        return $this->count();
    }
    public function removeAll($storage) {
        foreach ($storage->__objs as $id => $obj) {
            unset($this->__objs[$id], $this->__data[$id]);
        }
        return $this->count();
    }
    public function removeAllExcept($storage) {
        foreach ($this->__objs as $id => $obj) {
            if (!isset($storage->__objs[$id])) {
                unset($this->__objs[$id], $this->__data[$id]);
            }
        }
        return $this->count();
    }
    public function getHash($object) { return spl_object_hash($object); }
    public function count($mode = COUNT_NORMAL) { return count($this->__objs); }
    public function rewind() { $this->__ids = array_keys($this->__objs); $this->__pos = 0; }
    public function valid() { return isset($this->__ids[$this->__pos]) && isset($this->__objs[$this->__ids[$this->__pos]]); }
    public function key() { return $this->__pos; }
    public function current() { return $this->__objs[$this->__ids[$this->__pos]]; }
    public function next() { $this->__pos++; }
    public function getInfo() {
        if (!$this->valid()) { return null; }
        return $this->__data[$this->__ids[$this->__pos]];
    }
    public function setInfo($info) {
        if ($this->valid()) { $this->__data[$this->__ids[$this->__pos]] = $info; }
    }
    public function offsetExists($object) { return isset($this->__objs[spl_object_id($object)]); }
    public function offsetSet($object, $info = null) { $this->__attach($object, $info); }
    public function offsetUnset($object) {
        $id = spl_object_id($object);
        unset($this->__objs[$id], $this->__data[$id]);
    }
    public function offsetGet($object) {
        $id = spl_object_id($object);
        if (!isset($this->__objs[$id])) {
            throw new UnexpectedValueException('Object not found');
        }
        return $this->__data[$id];
    }
}
class ArrayIterator implements SeekableIterator, ArrayAccess, Serializable, Countable {
    private $storage = [];
    private $__keys = [];
    private $__pos = 0;
    public function __construct($array = []) {
        $this->storage = (array)$array;
        $this->__keys = array_keys($this->storage);
    }
    // `__serialize` shape of spl_array.c: [flags, storage, members, iteratorClass]
    // (members = the object's own properties; iteratorClass null = the default;
    // flags are not modelled, so always 0).
    public function __serialize(): array {
        $m = get_object_vars($this);
        unset($m['storage'], $m['__keys'], $m['__pos']);
        return [0, $this->storage, $m, null];
    }
    public function __unserialize(array $data): void {
        $this->storage = (array)($data[1] ?? []);
        foreach ($data[2] ?? [] as $k => $v) { $this->$k = $v; }
        $this->__keys = array_keys($this->storage);
    }
    // Serializable (spl_array.c): `x:i:<flags>;<storage>;m:<members>`.
    public function serialize() { $d = $this->__serialize(); return 'x:i:' . $d[0] . ';' . serialize($d[1]) . ';m:' . serialize($d[2]); }
    public function unserialize($data) { $this->__unserialize(__spl_unser_array(static::class, $data)); }
    public function rewind() { $this->__keys = array_keys($this->storage); $this->__pos = 0; }
    public function valid() { return $this->__pos < count($this->__keys); }
    public function current() { return $this->storage[$this->__keys[$this->__pos]]; }
    public function key() { return $this->__keys[$this->__pos]; }
    public function next() { $this->__pos++; }
    public function offsetExists($key) { return isset($this->storage[$key]); }
    public function offsetGet($key) { return $this->storage[$key] ?? null; }
    public function offsetSet($key, $value) {
        if ($key === null) { $this->storage[] = $value; }
        else { $this->storage[$key] = $value; }
    }
    public function offsetUnset($key) { unset($this->storage[$key]); }
    public function count() { return count($this->storage); }
    public function getArrayCopy() { return $this->storage; }
    public function append($value) { $this->storage[] = $value; }
    // spl_array's sort family: sort the storage in place, always true.
    public function asort(int $flags = SORT_REGULAR) { $s = $this->storage; asort($s, $flags); $this->storage = $s; return $this->__resorted(); }
    public function ksort(int $flags = SORT_REGULAR) { $s = $this->storage; ksort($s, $flags); $this->storage = $s; return $this->__resorted(); }
    public function uasort($callback) { $s = $this->storage; uasort($s, $callback); $this->storage = $s; return $this->__resorted(); }
    public function uksort($callback) { $s = $this->storage; uksort($s, $callback); $this->storage = $s; return $this->__resorted(); }
    public function natsort() { $s = $this->storage; natsort($s); $this->storage = $s; return $this->__resorted(); }
    public function natcasesort() { $s = $this->storage; natcasesort($s); $this->storage = $s; return $this->__resorted(); }
    private function __resorted() { $this->__keys = array_keys($this->storage); return true; }
    public function seek(int $offset) {
        if ($offset < 0 || $offset >= count($this->storage)) { throw new OutOfBoundsException("Seek position $offset is out of range"); }
        $this->__keys = array_keys($this->storage);
        $this->__pos = $offset;
    }
}
// `RecursiveArrayIterator`: ArrayIterator whose array/object elements are
// recursable children (WpOrg\Requests walks header data through
// RecursiveIteratorIterator(new RecursiveArrayIterator($data))).
class RecursiveArrayIterator extends ArrayIterator implements RecursiveIterator {
    const CHILD_ARRAYS_ONLY = 4;
    public function hasChildren(): bool {
        $cur = $this->current();
        return is_array($cur) || is_object($cur);
    }
    public function getChildren() {
        $cur = $this->current();
        if ($cur instanceof self) { return $cur; }
        return new static($cur);
    }
}
class ArrayObject implements IteratorAggregate, ArrayAccess, Serializable, Countable {
    private $storage = [];
    public function __construct($array = []) { $this->storage = (array)$array; }
    // `__serialize` shape of spl_array.c: [flags, storage, members, iteratorClass]
    // (members = the object's own properties; iteratorClass null = the default;
    // flags are not modelled, so always 0).
    public function __serialize(): array {
        $m = get_object_vars($this);
        unset($m['storage'], $m['__keys'], $m['__pos']);
        return [0, $this->storage, $m, null];
    }
    public function __unserialize(array $data): void {
        $this->storage = (array)($data[1] ?? []);
        foreach ($data[2] ?? [] as $k => $v) { $this->$k = $v; }
    }
    // Serializable (spl_array.c): `x:i:<flags>;<storage>;m:<members>`.
    public function serialize() { $d = $this->__serialize(); return 'x:i:' . $d[0] . ';' . serialize($d[1]) . ';m:' . serialize($d[2]); }
    public function unserialize($data) { $this->__unserialize(__spl_unser_array(static::class, $data)); }
    // The iterator class lives off-object (no extra property in dumps / casts).
    private static $__iterClass;
    public function getIterator() { $c = $this->getIteratorClass(); return new $c($this->storage); }
    // Created only by setIteratorClass: a WeakMap is an object and takes a handle.
    public function getIteratorClass() { return self::$__iterClass === null ? 'ArrayIterator' : (self::$__iterClass[$this] ?? 'ArrayIterator'); }
    public function setIteratorClass($iteratorClass) {
        if (!is_string($iteratorClass) || !is_a($iteratorClass, 'ArrayIterator', true)) {
            throw new TypeError('ArrayObject::setIteratorClass(): Argument #1 ($iteratorClass) must be a class name derived from ArrayIterator, ' . (is_string($iteratorClass) ? $iteratorClass : get_debug_type($iteratorClass)) . ' given');
        }
        self::$__iterClass ??= new WeakMap;
        self::$__iterClass[$this] = $iteratorClass;
    }
    public function exchangeArray($array) { $old = $this->storage; $this->storage = (array)$array; return $old; }
    public function offsetExists($key) { return isset($this->storage[$key]); }
    public function offsetGet($key) { return $this->storage[$key] ?? null; }
    public function offsetSet($key, $value) {
        if ($key === null) { $this->storage[] = $value; }
        else { $this->storage[$key] = $value; }
    }
    public function offsetUnset($key) { unset($this->storage[$key]); }
    public function count() { return count($this->storage); }
    public function getArrayCopy() { return $this->storage; }
    public function append($value) { $this->storage[] = $value; }
    // spl_array's sort family: sort the storage in place, always true.
    public function asort(int $flags = SORT_REGULAR) { $s = $this->storage; asort($s, $flags); $this->storage = $s; return $this->__resorted(); }
    public function ksort(int $flags = SORT_REGULAR) { $s = $this->storage; ksort($s, $flags); $this->storage = $s; return $this->__resorted(); }
    public function uasort($callback) { $s = $this->storage; uasort($s, $callback); $this->storage = $s; return $this->__resorted(); }
    public function uksort($callback) { $s = $this->storage; uksort($s, $callback); $this->storage = $s; return $this->__resorted(); }
    public function natsort() { $s = $this->storage; natsort($s); $this->storage = $s; return $this->__resorted(); }
    public function natcasesort() { $s = $this->storage; natcasesort($s); $this->storage = $s; return $this->__resorted(); }
    private function __resorted() { return true; }
}
// `IteratorIterator` wraps any Traversable as a concrete `Iterator`, resolving an
// `IteratorAggregate` to its inner iterator once at construction; protocol calls
// delegate to the inner. `getInnerIterator()` returns the wrapped iterator.
class IteratorIterator implements OuterIterator {
    private $__it;
    public function __construct($iterator) {
        if ($iterator instanceof IteratorAggregate) { $iterator = $iterator->getIterator(); }
        $this->__it = $iterator;
    }
    // spl_dual_it: current/key are fetched ONCE per step and cached, so a
    // filter's accept() and the consumer see the same value (Symfony's
    // RecursiveDirectoryIterator builds a new SplFileInfo per current()).
    private $__cv = false;
    private $__cc = null;
    private $__ck = null;
    protected function __iiFree() { $this->__cv = false; $this->__cc = $this->__ck = null; }
    protected function __iiFetch($check = true) {
        $this->__iiFree();
        if ($check && !$this->__it->valid()) { return false; }
        $this->__cc = $this->__it->current();
        $this->__ck = $this->__it->key();
        return $this->__cv = true;
    }
    public function getInnerIterator() { return $this->__it; }
    public function rewind() { $this->__iiFree(); $this->__it->rewind(); $this->__iiFetch(); }
    public function valid() { return $this->__cv; }
    public function current() { return $this->__cc; }
    public function key() { return $this->__ck; }
    public function next() { $this->__iiFree(); $this->__it->next(); $this->__iiFetch(); }
    // SPL's dual-iterators forward unknown method calls to the inner iterator
    // (spl_dual_it_call_method): `$filterIt->getFilename()` reaches the
    // wrapped (Recursive)DirectoryIterator down the chain. Symfony Finder's
    // whole Iterator/ stack leans on this.
    public function __call($name, $args) { return $this->__it->$name(...$args); }
}
// `MultipleIterator` (spl_observer.c): iterates attached iterators in lockstep;
// sub-iterators are kept in attach order keyed by object id (SplObjectStorage-like),
// each with its `info` (the key under MIT_KEYS_ASSOC).
class MultipleIterator implements Iterator {
    const MIT_NEED_ANY = 0;
    const MIT_NEED_ALL = 1;
    const MIT_KEYS_NUMERIC = 0;
    const MIT_KEYS_ASSOC = 2;
    private $__its = [];
    private $__flags;
    public function __construct(int $flags = MultipleIterator::MIT_NEED_ALL | MultipleIterator::MIT_KEYS_NUMERIC) { $this->__flags = $flags; }
    public function getFlags(): int { return $this->__flags; }
    public function setFlags(int $flags): void { $this->__flags = $flags; }
    public function attachIterator(Iterator $iterator, string|int|null $info = null): void {
        if ($info !== null) {
            foreach ($this->__its as [, $i]) {
                if ($i === $info) { throw new InvalidArgumentException('Key duplication error'); }
            }
        }
        $this->__its[spl_object_id($iterator)] = [$iterator, $info];
    }
    public function detachIterator(Iterator $iterator): void { unset($this->__its[spl_object_id($iterator)]); }
    public function containsIterator(Iterator $iterator): bool { return isset($this->__its[spl_object_id($iterator)]); }
    public function countIterators(): int { return count($this->__its); }
    public function rewind(): void { foreach ($this->__its as [$it]) { $it->rewind(); } }
    public function next(): void { foreach ($this->__its as [$it]) { $it->next(); } }
    public function valid(): bool {
        if (!$this->__its) { return false; }
        $all = ($this->__flags & self::MIT_NEED_ALL) !== 0;
        foreach ($this->__its as [$it]) {
            $v = $it->valid();
            if ($all && !$v) { return false; }
            if (!$all && $v) { return true; }
        }
        return $all;
    }
    private function __all(bool $key): array {
        $out = [];
        $n = 0;
        foreach ($this->__its as [$it, $info]) {
            if ($it->valid()) {
                $v = $key ? $it->key() : $it->current();
            } elseif ($this->__flags & self::MIT_NEED_ALL) {
                throw new RuntimeException('Called ' . ($key ? 'key' : 'current') . '() with non valid sub iterator');
            } else {
                $v = null;
            }
            if ($this->__flags & self::MIT_KEYS_ASSOC) {
                if ($info === null) { throw new InvalidArgumentException('Sub-Iterator is associated with NULL'); }
                $out[$info] = $v;
            } else {
                $out[$n++] = $v;
            }
        }
        return $out;
    }
    public function current(): array { return $this->__all(false); }
    public function key(): array { return $this->__all(true); }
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
    // spl_filter_it_fetch: fetch, accept() or step the inner, until done.
    private function __fiFetch() {
        while ($this->__iiFetch()) {
            if ($this->accept()) { return; }
            $this->getInnerIterator()->next();
        }
        $this->__iiFree();
    }
    public function rewind() { $this->__iiFree(); $this->getInnerIterator()->rewind(); $this->__fiFetch(); }
    public function next() { $this->__iiFree(); $this->getInnerIterator()->next(); $this->__fiFetch(); }
}
class CallbackFilterIterator extends FilterIterator {
    private $__cb;
    public function __construct($iterator, $callback) {
        parent::__construct($iterator);
        $this->__cb = $callback;
    }
    public function accept(): bool {
        $cb = $this->__cb;
        return (bool) $cb($this->current(), $this->key(), $this->getInnerIterator());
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
interface SplObserver { public function update(SplSubject $subject): void; }
interface SplSubject {
    public function attach(SplObserver $observer): void;
    public function detach(SplObserver $observer): void;
    public function notify(): void;
}
// `LimitIterator`: the [offset, offset+limit) window of the inner iterator
// (spl_limit_it_seek: SeekableIterator inners seek directly, others are
// rewound for a backward seek and stepped forward with next()).
class LimitIterator extends IteratorIterator {
    private $__off;
    private $__lim;
    private $__pos = 0;
    public function __construct(Iterator $iterator, int $offset = 0, int $limit = -1) {
        if ($offset < 0) { throw new ValueError('LimitIterator::__construct(): Argument #2 ($offset) must be greater than or equal to 0'); }
        if ($limit < -1) { throw new ValueError('LimitIterator::__construct(): Argument #3 ($limit) must be greater than or equal to -1'); }
        parent::__construct($iterator);
        $this->__off = $offset;
        $this->__lim = $limit;
    }
    public function rewind(): void {
        $this->__iiFree();
        $this->getInnerIterator()->rewind();
        $this->__pos = 0;
        $this->__liSeek($this->__off);
    }
    // spl_limit_it_seek.
    private function __liSeek($offset) {
        $in = $this->getInnerIterator();
        if ($offset !== $this->__pos && $in instanceof SeekableIterator) {
            $this->__iiFree();
            $in->seek($offset);
            $this->__pos = $offset;
            if (($this->__lim === -1 || $this->__pos < $this->__off + $this->__lim) && $in->valid()) { $this->__iiFetch(false); }
        } else {
            if ($offset < $this->__pos) { $this->__iiFree(); $in->rewind(); $this->__pos = 0; }
            while ($offset > $this->__pos && $in->valid()) { $this->__iiFree(); $in->next(); $this->__pos++; }
            if ($in->valid()) { $this->__iiFetch(); }
        }
    }
    public function seek(int $offset): int {
        if ($offset < $this->__off) {
            throw new OutOfBoundsException("Cannot seek to $offset which is below the offset {$this->__off}");
        }
        if ($this->__lim !== -1 && $offset >= $this->__off + $this->__lim) {
            throw new OutOfBoundsException("Cannot seek to $offset which is behind offset {$this->__off} plus count {$this->__lim}");
        }
        $this->__liSeek($offset);
        return $this->__pos;
    }
    public function valid(): bool {
        return ($this->__lim === -1 || $this->__pos < $this->__off + $this->__lim) && parent::valid();
    }
    public function next(): void {
        $this->__iiFree();
        $this->getInnerIterator()->next();
        $this->__pos++;
        if ($this->__lim === -1 || $this->__pos < $this->__off + $this->__lim) { $this->__iiFetch(); }
    }
    public function getPosition(): int { return $this->__pos; }
}
// `CachingIterator`: one element ahead of the inner iterator (spl_caching_it_next
// fetches current/key, then advances the inner), so hasNext() is the inner's
// valid(). CALL_TOSTRING (default) snapshots the string form at fetch time;
// FULL_CACHE keeps every fetched key => value for ArrayAccess/getCache/count.
class CachingIterator extends IteratorIterator implements ArrayAccess, Countable, Stringable {
    const CALL_TOSTRING = 1;
    const CATCH_GET_CHILD = 16;
    const TOSTRING_USE_KEY = 2;
    const TOSTRING_USE_CURRENT = 4;
    const TOSTRING_USE_INNER = 8;
    const FULL_CACHE = 256;
    private $__cf;
    private $__ok = false;
    private $__cur = null;
    private $__key = null;
    private $__str = null;
    private $__cache = [];
    private $__kids = null;
    protected function __ciKids() { return $this->__kids; }
    public function __construct(Iterator $iterator, int $flags = self::CALL_TOSTRING) {
        parent::__construct($iterator);
        $this->setFlags($flags);
    }
    // spl_caching_it_next: fetch, snapshot, then step the inner WITHOUT
    // fetching (so hasNext() is the inner's valid()).
    private function __fetch() {
        if (!($this->__ok = $this->__iiFetch())) { $this->__cur = $this->__key = $this->__str = null; return; }
        $this->__cur = parent::current();
        $this->__key = parent::key();
        if ($this->__cf & self::CALL_TOSTRING) { $this->__str = (string) $this->__cur; }
        if ($this->__cf & self::FULL_CACHE) { $this->__cache[$this->__key] = $this->__cur; }
        // RecursiveCachingIterator: the children iterator is built at fetch
        // time (CATCH_GET_CHILD swallows hasChildren/getChildren exceptions).
        $this->__kids = null;
        if ($this instanceof RecursiveCachingIterator) {
            $in = $this->getInnerIterator();
            try {
                if ($in->hasChildren()) { $this->__kids = new RecursiveCachingIterator($in->getChildren(), $this->__cf); }
            } catch (Throwable $e) {
                if (!($this->__cf & self::CATCH_GET_CHILD)) { throw $e; }
            }
        }
        $this->getInnerIterator()->next();
    }
    public function rewind(): void { $this->__iiFree(); $this->getInnerIterator()->rewind(); $this->__cache = []; $this->__fetch(); }
    public function valid(): bool { return $this->__ok; }
    public function current(): mixed { return $this->__cur; }
    public function key(): mixed { return $this->__key; }
    public function next(): void { $this->__fetch(); }
    public function hasNext(): bool { return $this->getInnerIterator()->valid(); }
    public function getFlags(): int { return $this->__cf; }
    public function setFlags(int $flags): void {
        $str = $flags & (self::CALL_TOSTRING | self::TOSTRING_USE_KEY | self::TOSTRING_USE_CURRENT | self::TOSTRING_USE_INNER);
        if ($str & ($str - 1)) {
            throw new ValueError(static::class . '::' . ($this->__cf === null ? '__construct' : 'setFlags') . '(): Argument #' . ($this->__cf === null ? 2 : 1) . ' ($flags) must contain only one of CachingIterator::CALL_TOSTRING, CachingIterator::TOSTRING_USE_KEY, CachingIterator::TOSTRING_USE_CURRENT, or CachingIterator::TOSTRING_USE_INNER');
        }
        if ($this->__cf !== null) {
            if (($this->__cf & self::CALL_TOSTRING) && !($flags & self::CALL_TOSTRING)) { throw new InvalidArgumentException('Unsetting flag CALL_TO_STRING is not possible'); }
            if (($this->__cf & self::TOSTRING_USE_INNER) && !($flags & self::TOSTRING_USE_INNER)) { throw new InvalidArgumentException('Unsetting flag TOSTRING_USE_INNER is not possible'); }
            if (($flags & self::FULL_CACHE) && !($this->__cf & self::FULL_CACHE)) { $this->__cache = []; }
        }
        $this->__cf = $flags;
    }
    public function __toString(): string {
        if ($this->__cf & self::TOSTRING_USE_KEY) { return (string) $this->__key; }
        if ($this->__cf & self::TOSTRING_USE_CURRENT) { return (string) $this->__cur; }
        if ($this->__cf & self::TOSTRING_USE_INNER) { return (string) $this->getInnerIterator()->current(); }
        if (!($this->__cf & self::CALL_TOSTRING)) {
            throw new BadMethodCallException(static::class . ' does not fetch string value (see CachingIterator::__construct)');
        }
        return (string) $this->__str;
    }
    private function __full() {
        if (!($this->__cf & self::FULL_CACHE)) {
            throw new BadMethodCallException(static::class . ' does not use a full cache (see CachingIterator::__construct)');
        }
    }
    public function getCache(): array { $this->__full(); return $this->__cache; }
    public function count(): int { $this->__full(); return count($this->__cache); }
    public function offsetGet($key): mixed {
        $this->__full();
        if (!array_key_exists($key, $this->__cache)) { trigger_error("Undefined array key \"$key\"", E_USER_WARNING); return null; }
        return $this->__cache[$key];
    }
    public function offsetSet($key, $value): void { $this->__full(); $this->__cache[$key] = $value; }
    public function offsetExists($key): bool { $this->__full(); return isset($this->__cache[$key]); }
    public function offsetUnset($key): void { $this->__full(); unset($this->__cache[$key]); }
}
class RecursiveCachingIterator extends CachingIterator implements RecursiveIterator {
    public function __construct(RecursiveIterator $iterator, int $flags = self::CALL_TOSTRING) { parent::__construct($iterator, $flags); }
    public function hasChildren(): bool { return $this->__ciKids() !== null; }
    public function getChildren(): ?RecursiveCachingIterator { return $this->__ciKids(); }
}
// `RecursiveTreeIterator`: an ASCII-art tree over a RecursiveCachingIterator
// (spl_recursive_tree_iterator_get_prefix/entry).
class RecursiveTreeIterator extends RecursiveIteratorIterator {
    const BYPASS_CURRENT = 4; const BYPASS_KEY = 8;
    const PREFIX_LEFT = 0; const PREFIX_MID_HAS_NEXT = 1; const PREFIX_MID_LAST = 2;
    const PREFIX_END_HAS_NEXT = 3; const PREFIX_END_LAST = 4; const PREFIX_RIGHT = 5;
    private $__rtFlags;
    private $__rtPrefix = ['', '| ', '  ', '|-', '\\-', ''];
    private $__rtPostfix = '';
    public function __construct($iterator, int $flags = self::BYPASS_KEY, int $cachingIteratorFlags = CachingIterator::CATCH_GET_CHILD, int $mode = self::SELF_FIRST) {
        if ($iterator instanceof IteratorAggregate) { $iterator = $iterator->getIterator(); }
        parent::__construct(new RecursiveCachingIterator($iterator, $cachingIteratorFlags), $mode, $flags);
        $this->__rtFlags = $flags;
    }
    private function __rtPre() {
        $s = $this->__rtPrefix[0];
        $d = $this->getDepth();
        for ($l = 0; $l < $d; $l++) { $s .= $this->getSubIterator($l)->hasNext() ? $this->__rtPrefix[1] : $this->__rtPrefix[2]; }
        $s .= $this->getSubIterator($d)->hasNext() ? $this->__rtPrefix[3] : $this->__rtPrefix[4];
        return $s . $this->__rtPrefix[5];
    }
    private function __rtEntry() {
        $c = $this->getSubIterator()->current();
        return is_array($c) ? 'Array' : (string) $c;
    }
    public function getPrefix(): string { return $this->__rtPre(); }
    public function getEntry(): ?string { return $this->__rtEntry(); }
    public function getPostfix(): string { return $this->__rtPostfix; }
    public function setPostfix(string $postfix): void { $this->__rtPostfix = $postfix; }
    public function setPrefixPart(int $part, string $value): void {
        if ($part < 0 || $part > 5) { throw new ValueError('RecursiveTreeIterator::setPrefixPart(): Argument #1 ($part) must be a RecursiveTreeIterator::PREFIX_* constant'); }
        $this->__rtPrefix[$part] = $value;
    }
    public function current(): mixed {
        if ($this->__rtFlags & self::BYPASS_CURRENT) { return $this->getSubIterator()->current(); }
        return $this->__rtPre() . $this->__rtEntry() . $this->__rtPostfix;
    }
    public function key(): mixed {
        $k = $this->getSubIterator()->key();
        if ($this->__rtFlags & self::BYPASS_KEY) { return $k; }
        return $this->__rtPre() . $k . $this->__rtPostfix;
    }
}
// `InfiniteIterator`: next() past the end rewinds the inner iterator.
class InfiniteIterator extends IteratorIterator {
    public function next(): void {
        $this->__iiFree();
        $in = $this->getInnerIterator();
        $in->next();
        if (!$in->valid()) { $in->rewind(); }
        if ($in->valid()) { $this->__iiFetch(false); }
    }
}
// `NoRewindIterator`: rewind() is a no-op; iteration continues from wherever
// the inner iterator stands.
class NoRewindIterator extends IteratorIterator {
    public function rewind(): void {}
    // No caching: every call goes straight to the inner iterator.
    public function valid(): bool { return $this->getInnerIterator()->valid(); }
    public function key(): mixed { return $this->getInnerIterator()->key(); }
    public function current(): mixed { return $this->getInnerIterator()->current(); }
    public function next(): void { $this->getInnerIterator()->next(); }
}
// `ParentIterator`: only the elements that have children.
class ParentIterator extends RecursiveFilterIterator {
    public function accept(): bool { return $this->getInnerIterator()->hasChildren(); }
}
class RecursiveCallbackFilterIterator extends CallbackFilterIterator implements RecursiveIterator {
    private $__rcb;
    public function __construct(RecursiveIterator $iterator, callable $callback) {
        parent::__construct($iterator, $callback);
        $this->__rcb = $callback;
    }
    public function hasChildren(): bool { return $this->getInnerIterator()->hasChildren(); }
    public function getChildren(): RecursiveCallbackFilterIterator {
        return new static($this->getInnerIterator()->getChildren(), $this->__rcb);
    }
}
class AppendIterator implements OuterIterator {
    private $__its = [];
    private $__idx = 0;
    public function __construct() {}
    public function append($iterator) { $this->__its[] = $iterator; }
    public function getInnerIterator() { return $this->__its[$this->__idx] ?? null; }
    private function __settle() {
        while ($this->__idx < count($this->__its) && !$this->__its[$this->__idx]->valid()) {
            $this->__idx++;
            if ($this->__idx < count($this->__its)) { $this->__its[$this->__idx]->rewind(); }
        }
    }
    public function rewind() {
        $this->__idx = 0;
        if (count($this->__its) > 0) { $this->__its[0]->rewind(); }
        $this->__settle();
    }
    public function valid() { return $this->__idx < count($this->__its) && $this->__its[$this->__idx]->valid(); }
    public function current() { return $this->valid() ? $this->__its[$this->__idx]->current() : null; }
    public function key() { return $this->valid() ? $this->__its[$this->__idx]->key() : null; }
    public function next() {
        if ($this->valid()) { $this->__its[$this->__idx]->next(); }
        $this->__settle();
    }
}
// `SplFixedArray`: a fixed-size, integer-indexed array. Backed by `$__storage`
// filled with nulls to `$__size`; out-of-range offsets throw RuntimeException.
final class InternalIterator implements Iterator {
    public $__src;
    private $__i = 0;
    private function __construct() {}
    public function current(): mixed {
        if ($this->__i >= $this->__src->__size) { throw new OutOfBoundsException('Index invalid or out of range'); }
        return $this->__src->__storage[$this->__i];
    }
    public function key(): mixed { return $this->__i; }
    public function next(): void { $this->__i++; }
    public function valid(): bool { return $this->__i < $this->__src->__size; }
    public function rewind(): void { $this->__i = 0; }
}

class SplFixedArray implements IteratorAggregate, ArrayAccess, Countable, JsonSerializable {
    // Public only for InternalIterator's live reads; hidden like every prelude `__` property.
    public $__storage = [];
    public $__size = 0;
    public function __construct(int $size = 0) {
        if ($size < 0) { throw new ValueError('SplFixedArray::__construct(): Argument #1 ($size) must be greater than or equal to 0'); }
        $this->__size = $size;
        $this->__storage = $size > 0 ? array_fill(0, $size, null) : [];
    }
    // spl_offset_convert_to_long: canonical integer strings, bools and floats
    // (deprecated when fractional) index; anything else is a TypeError.
    private static function __index($i) {
        if (is_int($i)) { return $i; }
        if (is_bool($i)) { return (int) $i; }
        if (is_float($i)) {
            if ($i != (int) $i) { \__deprecated_from_caller('Implicit conversion from float ' . var_export($i, true) . ' to int loses precision'); }
            return (int) $i;
        }
        if (is_string($i) && (string) (int) $i === $i) { return (int) $i; }
        if (is_resource($i)) {
            \__warning_from_caller('Resource ID#' . (int) $i . ' used as offset, casting to integer (' . (int) $i . ')');
            return (int) $i;
        }
        throw new TypeError('Cannot access offset of type ' . get_debug_type($i) . ' on SplFixedArray');
    }
    #[\Deprecated(since: "8.4", message: "this method is obsolete, as serialization hooks are provided by __unserialize() and __serialize()")]
    public function __wakeup(): void {}
    public function __serialize(): array {
        $out = $this->__storage;
        foreach (get_object_vars($this) as $k => $v) { $out[$k] = $v; }
        return $out;
    }
    public function __unserialize(array $data): void {
        $this->__storage = [];
        foreach ($data as $k => $v) {
            if (is_int($k)) { $this->__storage[] = $v; } else { $this->$k = $v; }
        }
        $this->__size = count($this->__storage);
    }
    public function __debugInfo() { return $this->__serialize(); }
    public function count(): int { return $this->__size; }
    public function toArray(): array { return $this->__storage; }
    public static function fromArray(array $array, bool $preserveKeys = true): SplFixedArray {
        if (!$preserveKeys) {
            $a = new SplFixedArray(count($array));
            $a->__storage = array_values($array);
            return $a;
        }
        $n = 0;
        foreach ($array as $k => $v) {
            if (!is_int($k) || $k < 0) { throw new InvalidArgumentException('array must contain only positive integer keys'); }
            if ($k + 1 > $n) { $n = $k + 1; }
        }
        $a = new SplFixedArray($n);
        foreach ($array as $k => $v) { $a->__storage[$k] = $v; }
        return $a;
    }
    public function getSize(): int { return $this->__size; }
    public function setSize(int $size) {
        if ($size < 0) { throw new ValueError('SplFixedArray::setSize(): Argument #1 ($size) must be greater than or equal to 0'); }
        if ($size < $this->__size) {
            $this->__storage = array_slice($this->__storage, 0, $size);
        } else {
            for ($i = $this->__size; $i < $size; $i++) { $this->__storage[$i] = null; }
        }
        $this->__size = $size;
        return true;
    }
    public function offsetExists($index): bool {
        $i = self::__index($index);
        return $i >= 0 && $i < $this->__size && $this->__storage[$i] !== null;
    }
    public function offsetGet($index): mixed {
        $i = self::__index($index);
        if ($i < 0 || $i >= $this->__size) { throw new OutOfBoundsException('Index invalid or out of range'); }
        return $this->__storage[$i];
    }
    public function offsetSet($index, mixed $value): void {
        if ($index === null) { throw new Error('[] operator not supported for SplFixedArray'); }
        $i = self::__index($index);
        if ($i < 0 || $i >= $this->__size) { throw new OutOfBoundsException('Index invalid or out of range'); }
        $this->__storage[$i] = $value;
    }
    public function offsetUnset($index): void {
        $i = self::__index($index);
        if ($i < 0 || $i >= $this->__size) { throw new OutOfBoundsException('Index invalid or out of range'); }
        $this->__storage[$i] = null;
    }
    public function getIterator(): Iterator {
        $it = unserialize('O:16:"InternalIterator":0:{}'); // skips the private constructor
        $it->__src = $this;
        return $it;
    }
    public function jsonSerialize(): array { return $this->__storage; }
}

// `x:i:<flags>;<storage>;m:<members>` (ArrayObject/ArrayIterator::unserialize)
// as the `__unserialize` data array.
function __spl_unser_array($cls, $data) {
    $bad = 'Error at offset %d of ' . strlen($data) . ' bytes';
    if (!preg_match('/^x:i:(\d+);/', $data, $m)) { throw new UnexpectedValueException(sprintf($bad, 0)); }
    $s = __unserialize_prefix($data, strlen($m[0]));
    if ($s === false || substr($data, $s[1], 3) !== ';m:') { throw new UnexpectedValueException(sprintf($bad, strlen($m[0]))); }
    $mem = __unserialize_prefix($data, $s[1] + 3);
    if ($mem === false || !is_array($mem[0])) { throw new UnexpectedValueException(sprintf($bad, $s[1])); }
    return [(int)$m[1], $s[0], $mem[0], null];
}
