# Revisione pre-pin S-195, trentasettesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

14 sonde in `/private/tmp/claude-501/rev195am/` (`r37_*`, 546 righe sorgente, 631 di uscita), 1 minimo in `min/`. Nessun panico, timeout, fuga `phpr:`.
Cancello vs s192: `sonde-gate: 14 probes, 631 lines · equal to oracle: previous 299, candidate 519 · bites 59` (s191: identico). `min/`: `sonde-gate: 1 probes, 3 lines · equal to oracle: previous 3, candidate 1 · bites 2`.
0 morsi su: (n1) stato cambiato fra diagnostica e bind (gestore, `error_reporting`, `@`, ob), buchi nominati, `getClosure`, idiomi di framework, chiamate statiche, errori di `f(...)` (97 casi), ArrayObject/enum, spread, tipi stretti, `#[\Deprecated]`, frecce statiche.

## Morsi (1 radice, 59 righe del cancello: 31 «was right», 28 «lost error» sugli stessi casi)

1. **L'eccezione del gestore per una diagnostica PENDENTE nasce dentro il bind rifiutato e viene presa dal `try` attorno al bind** — `min/n1_pending_exception_caught_by_bind_try.php` #1, #2; `r37_n1_try.php`, `r37_n1_kinds.php` #1-8, #17-18, `r37_n1_ctx.php` #3, #4, #6, #7 (generatore, eval, usort).
   Gestore che lancia; `$x = "5 apples" + 1; try { $r = (new A)->m(...)->bindTo(null); } catch (ErrorException $e) { return "CAUGHT"; }`: oracle e s192 `outside: A non-numeric value encountered` (il try non la vede); candidato `CAUGHT IN BIND TRY: …`. Con `finally`: solo il candidato esegue `[finally ran]`.
   Radice: `vm/calls.rs` `reject_static_bind`, il primo `self.flush_diags(line)?` (n1; già il flush unico di m1 lo faceva): consegna al gestore, DENTRO il bind, diagnostiche nate in istruzioni precedenti. Su s192 questi bind non svuotavano la coda e l'eccezione usciva alla prima emissione, fuori dal try. Difetto generale della coda differita (un `echo` nel try fa lo stesso su ogni pin), ma qui s192 == oracle e il candidato no.

## Azioni

1. Cura di radice: con un gestore utente attivo consegnare la diagnostica dove nasce (o svuotare la coda all'ingresso di ogni `try`).
2. In alternativa minima: dichiarare il caso come residuo della coda differita (delibera dell'utente).
3. Aggiungere il minimo e `r37_n1_try/kinds/ctx` a `sonde/`.

## Residui (non passi indietro)

- `new MB(flags: 2, array: [...])->q`: `ARRAY_AS_PROPS` ignorato, Warning e null (s192: «Unknown named parameter $flags»); `ArrayObject::getFlags()` manca.
- `Closure::fromCallable([$kid,'pv'])`: testo con `Svc::pv()` invece di `Kid::pv()`.
- `array_map(Z::from(...), …)`: «Call to undefined method Z::from()»; `array_map('g', [1])` con generatore corto: «passed in … on line N».
- `parent::m(...)`, `$this->$n(...)` non supportati (ogni pin).
