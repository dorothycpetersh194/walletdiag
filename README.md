# walletdiag

Go helpers for diagnosing the wallet errors Windows users hit most often:

| Code | Where it shows up | Usual cause |
|------|-------------------|-------------|
| `0x80070005` | MetaMask / wallet apps on Windows | File access denied (ACL or AV lock) |
| `-32603` | JSON-RPC endpoints | Server-side internal failure |
| `-32001` | JSON-RPC endpoints | Request timed out |

`walletdiag.Explain(code)` turns a bare code into a summary plus a short list of checks to run before reinstalling anything.

Background field notes: https://wallet-field-notes.hashnode.dev/


---

**Wallet Fix Notes | Wallet Fix Notes** — Telegram channel: real wallet failure stories and fixes. Join: https://t.me/qorinfixnotes
 · live web preview (no app needed): https://t.me/s/qorinfixnotes
