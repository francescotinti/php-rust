# Revisione pre-pin S-195, trentanovesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

49 sonde in `/private/tmp/claude-501/rev195ao/` (`r39_*`, 2.643 righe sorgente, 3.178 di uscita), 4 minimi in `min/`. Nessun panico, timeout, fuga `phpr:`.
Cancello vs s192: `sonde-gate: 49 probes, 3178 lines · equal to oracle: previous 1100, candidate 1571 · bites 47` (s191: 47). `min/`: `sonde-gate: 4 probes, 21 lines · equal to oracle: previous 9, candidate 6 · bites 8`.
0 morsi su: p4 multi-riga, forme della coppia di `Nop`, 48 chiamati via prelude/builtin/magici × 3 pendenti × 3 modi, generatori, distruttori, 2+ pendenti × 10 modi di gestore, spazzata framework.

## Morsi

1. **p1 — la diagnostica PROPRIA del chiamato esce come «del chiamante»** (26 «era giusto») — `min/p1_callee_own_coercion_delivered_as_callers.php`; `r39_coerce_echo_*.php`.
   `function fe(int $x) { echo "in"; try {…} }` (riga 2), `fe(1.5)` (riga 4): oracle e s192 `Deprecated: Implicit conversion … on line 2`, gestore `fn=fe`; candidato riga 4, `fn=-`, `getLine` del chiamante.
   Radice: `vm/calls.rs` `diag_point`: la coppia d'ingresso tratta tutto il pendente come del chiamante, ma `enter_callee` ha appena accodato la conversione del parametro.
2. **p1 — try lasciato con `return`: consegna nel `finally`** (2) — `min/p1_try_return_diag_delivered_in_finally.php`; `r39_nop_throw.php` #19.
   Oracle e s192 `c2`; candidato: l'ErrorException scappa. Radice: `compile/assign.rs` `try_stmt`: nessuna consegna sull'uscita per `return`; consegna il `Nop` prima del try interno al `finally`. Vicino al residuo (c), ma s192 == oracle.
3. **p3 — diagnostica diretta con altre pendenti: la pendente esce grezza** (4 «errore nuovo») — `min/p3_direct_diag_with_pending_renders_raw.php`; `r39_coerce_bt.php` #25.
   `$x = $u . od();` (`#[\Deprecated]`), gestore che stampa: oracle `[H Function od()…][H Undefined variable]`; s192 `[H Undefined variable]`; candidato `Warning: Undefined variable $u` grezzo. Radice: `vm/deprecated_attr.rs` `deprecated_notice` non passa da `raise_diagnostic_alone`.
4. **p3 — la diagnostica nata DENTRO il gestore torna al gestore** (13 «errore perso», regola c; s192 non era giusto sul testo) — `min/p3_handler_own_diag_goes_to_handler.php`; `r39_mp_raise{,u}.php`.
   Oracle: Warning grezzo; candidato: nessuno. Radice: `raise_diagnostic_alone`: resta pendente dietro le trattenute.

Artefatto, non morso: `r39_ml_throw.php:25` (candidato == s192).

## Azioni

1. La coppia consegni solo ciò che pendeva PRIMA di `enter_callee`; il binding si timbra sul chiamato.
2. Punto di consegna sull'uscita del try per `return`/`break`/`continue`.
3. `deprecated_notice`: svuotare prima la coda.
4. Diagnostiche nate nel gestore: grezze prima di reinserire le trattenute.

## Residui

- `array_map(Suit::from(...), …)`: Error su entrambi.
- `function() use ($u)` con gestore che lancia: nessun errore (anche s192).
- Distruttore con try, gestore che lancia: corpo saltato (anche s192).
