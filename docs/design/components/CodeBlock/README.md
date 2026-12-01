# CodeBlock

A code sample in an article: file path, numbered lines, a yank button and an optional test result.

- Markup: `<figure class="om-code">` with `.om-code-head` (path + a `yank` button that copies), `<pre><code>` with one `.ln` span per line (numbers come from CSS), and an optional `.om-code-foot`.
- Highlight with `.k` keywords (`accent-2`), `.s` strings (`green`), `.f` functions (`accent`, bold), `.n` numbers (`yellow`), `.c` comments (`text-muted` italic). The real site can map Phiki/Shiki tokens onto these classes.
- Add `✓ PASS <TestClass>` in the foot when the snippet is a passing test.
- The button says “yank”, the Vim word for copy; after copying it reads “yanked” for 2 s.
