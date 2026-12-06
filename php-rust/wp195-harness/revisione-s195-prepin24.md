# Revisione pre-pin S-195, ventiquattresimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

13 sonde in `/private/tmp/claude-501/rev195z/` (847 righe sorgente, 816 di uscita) più 2 minimi in `min/`. Nessun panico, timeout, rc>1 o uscita con `phpr:` (controllo di fuga su tutte le uscite del candidato: 0).
Cancello vs s192: `sonde-gate: 13 probes, 816 lines · equal to oracle: previous 268, candidate 393 · bites 47`. `min/`: 2 probes, 16 lines · equal to oracle: previous 2, candidate 2 · bites 12. Contro s191: stessa riga (47 morsi).
0 morsi su: nomi sconosciuti o ripetuti verso classi interne e builtin (`b01`, 156 casi), funzioni utente/generatori/`__call`/`new` (`c01`), allargamento stretto (`c02`), `#[\Deprecated]` (`c03`), builtin con nome valido (`b14`, `b15`).

## Morsi (1 radice, 47 righe, tutti «lost error»)

1. **Un posizionale in eccesso dopo un nome valido (spread successivo) non è più rifiutato da chi non conta gli argomenti** — `min/m2_prelude_surplus_after_name.php`, `min/m1_enum_from_surplus.php`; `b10`–`b13` (20), `d01` (19), `d02` (6), `a01_enum.php` (2).
   - `new SplFixedArray(...['size'=>3],...[1])`: oracle `ArgumentCountError: SplFixedArray::__construct() expects at most 1 argument, 2 given`; s192 `Error: Named parameter $size overwrites previous argument`; candidato `ok`.
   - Uguale per `DateTimeZone`, `DateInterval`, `ReflectionClass/Property`, `WeakReference::create`, `ArrayObject::offsetGet/append`, `SplQueue::enqueue`, `DateTime::format/modify/setTime/createFromFormat`, sottoclassi utente, `new $c`, `$o->$m`.
   - `Z::from(...['value'=>1],...[5])`: oracle `ArgumentCountError … expects exactly 1 argument, 2 given`; s192 `ValueError: 5…`; candidato `ok Z`.
   Radice: `vm/calls.rs::split_args_from_array_value` (x2) passa l'intero dopo un nome come `POS_AFTER_NAMED`; `build_named_frame` lo lega oltre la posizione più alta e, finiti i parametri, lo mette in `surplus_arg` senza rifiuto. Un callee del prelude (sta per una funzione interna) non rifiuta mai l'eccesso. Per l'enum: `vm/named_call.rs::one_param_named` scarta il posizionale quando `value` è già legato (`if val.is_none()`). s192 rifiutava (messaggio sbagliato); il candidato riesce.

## Azioni

1. In `build_named_frame`: con `func.file == "prelude"` e senza variadico, un `POS_AFTER_NAMED` oltre `n_params` alza `ArgumentCountError` («expects at most/exactly N arguments, M given»).
2. In `one_param_named`: un secondo valore (posizionale dopo `value`) alza lo stesso errore invece di essere scartato.
3. Matrice prima del prossimo giro: metodi/costruttori del prelude × [nome valido + 1..3 posizionali in spread successivi] × vie; denti dai due minimi.

## Residui (non passi indietro)

- `Z::from(1,2)`, `new SplFixedArray(3,1)`, `Z::from()`: eccesso/difetto diretto mai rifiutato (uguale su s192).
- `Z::tryFrom(...['value'=>1],...[5])`: s192 `NULL`, candidato `Z`, oracle ArgumentCountError.
- `DateTime::createFromFormat(...['format'=>'Y'],...['2020'],...['2020'])`: «Call to a member function getName() on string» invece del TypeError.
- `setDate(...['year'=>2021],...[2])`: «Argument #3 ($day) not passed» invece di «expects exactly 3 arguments, 2 given».
