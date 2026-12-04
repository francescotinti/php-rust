# Revisione PRIMA del pin s193, quarto giro (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 19 sonde `y01…y19` in `/private/tmp/claude-501/rev195f/` (364 casi), cancello contro s192, s191, s190.

## Verdetto: NON PASSA — 56 morsi (28 casi × regole a e c), identici contro i tre pin

L'interruttore «nessun riferimento tipizzato vivo» legge un registro che NON vede tutte le celle condivise: dove la legatura non registra, la scrittura diretta allarga e lascia un float in una `string`. Tre vie (ipotesi sul perché, non provata sul codice):

```php
declare(strict_types=1);
class A{ public float|string $fs="5"; public string $s="s"; static string $ss="s"; }
$a=[new A]; $a[0]->s=&$a[0]->fs; $a[0]->fs=5;                 // (1) base annidata
$o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); unset($o); $q->fs=5;  // (2)
$o=new A; $r=&A::$ss; $o->fs=&$r; unset($r); $o->fs=5;        // (3) statica
```
- (1) oracle e s192/s191/s190: TypeError, `$s`="5" · candidato: nessun errore, **`float(5)` in `string $s`**. Idem `++`, `+=`, `$h->o->…`, `$h->arr[0]`, `$a["k"]["j"]`, `$this->t->fs`, alias `$q=$a[0]`, `foreach` (`y08` #1–3, `y17` #1–15, `y19` #8 #9 #16 #17).
- (2) idem, anche `O:1:"A":…R:2;` scritto a mano e clone del deserializzato (`y02` #3–5, `y18` #16).
- (3) oracle e pin: TypeError · candidato: `float(5)` dentro `A::$ss` (`y03` #9 #10).

Conto: 168 differenze candidato/s192 giudicate a mano: 138 raggiungono l'oracle, **28 passi indietro** (tutti visti dal cancello), 2 né l'uno né l'altro (sotto). Nessun crash, blocco o non-determinismo.

## Divergenze che NON sono passi indietro

- Hook `set(float|string $x)`: il parametro resta int (`gettype` "integer", oracle "double"; `y09` #3; s192 TypeError).
- `settype($r,"integer")` attraverso riferimento a `float|string`: `int(5)` nella proprietà (`y16` #9; s192 si fermava prima).
- Statiche tipizzate: nessuna coercizione né controllo (`A::$sfs=5` int, statica↔istanza condivise; `y03`); `A::$x=&A::$y` errore di parse.
- `unserialize`/Reflection `setValue`/`setRawValue`: nessun controllo di tipo (`y02`, `y09`, `y10`).
- Interruttore: con un riferimento tipizzato vivo altrove resta il TypeError di s192 (`y07`, p.16); `...[&$o->i]` ancora rifiutato (`y04` #1 #3).
- Uguali all'oracle: argomento-riferimento per copia (`$o->i` resta int), ritorni (`return $this->i`), clone, confini stretto/debole, builtin invariati.

## Azioni

1. Fermare la promozione. L'interruttore globale non regge: decidere sulla CELLA (se lo slot della proprietà scritta è un riferimento condiviso, niente allargamento), non sul registro.
2. In alternativa registrare le sorgenti in ogni legatura (base annidata, `unserialize` con `R:`, statiche) — più ampio e rischioso.
3. Portare `y01…y19` (+ `inc/`) in `sonde/`, dente da (1)(2)(3), rigiocare il cancello: atteso zero morsi.
