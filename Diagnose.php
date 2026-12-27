<?php

declare(strict_types=1);

namespace Dorothycpetersh194\WalletDiag;

/**
 * WalletDiag maps common wallet error codes and symptoms to plain-language
 * explanations and the fix that actually addresses the root cause
 * (chain-vs-cache state mismatches), not a reinstall.
 */
final class Diagnose
{
    /**
     * @return array{title: string, meaning: string, fix: string, docs: string}|null
     */
    public static function explain(int|string $code): ?array
    {
        $key = strtolower(trim((string) $code));

        return self::CATALOG[$key] ?? null;
    }

    /**
     * @return list<string> all known error codes
     */
    public static function knownCodes(): array
    {
        return array_keys(self::CATALOG);
    }

    private const CATALOG = [
        'nonce too high' => [
            'title' => 'Nonce too high',
            'meaning' => 'The wallet signed with a nonce higher than the next one the chain expects: a dropped/cancelled local tx was counted as mined, or account history was imported wrong.',
            'fix' => 'Reset the account state in the wallet so it re-syncs the nonce from the chain, or import the seed into a second wallet instance and send from there.',
            'docs' => 'https://qorinmirror.neocities.org/kb-nonce-too-high',
        ],
        '-32000' => [
            'title' => 'Nonce too high (RPC -32000)',
            'meaning' => 'Generic RPC rejection; when the message mentions the nonce it is a wallet nonce-counter desync, not a network fault.',
            'fix' => 'Reset account state, then retry. Compare the explorer nonce with the wallet nonce first.',
            'docs' => 'https://qorinmirror.neocities.org/nonce-too-high-metamask',
        ],
        '0x80070005' => [
            'title' => 'Access is denied (0x80070005)',
            'meaning' => 'A Windows-level file/permission error surfaced by the extension, usually locked extension data or AV interference — nothing to do with Ethereum itself.',
            'fix' => 'Close other browser instances holding the profile, re-enable the extension, re-authenticate. Never re-enter the seed phrase into a website.',
            'docs' => 'https://qorinwalletnotes.blogspot.com/2026/12/metamask-error-0x80070005-access-is.html',
        ],
        'balance zero' => [
            'title' => 'Balance stuck at zero while the explorer shows funds',
            'meaning' => 'The wallet reads its own synced index; the explorer reads the chain. The index is behind: stale RPC, syncing chain, or missing token metadata.',
            'fix' => 'Switch the network RPC to a healthy endpoint, force-refresh the token list, or add the token by contract address.',
            'docs' => 'https://qorinmirror.neocities.org/kb-trust-balance-zero',
        ],
        'sync frozen' => [
            'title' => 'Sync frozen ("still syncing…" forever)',
            'meaning' => 'A locally-indexing wallet wedged its indexer mid-run. The send path often still works; only the dashboard is stale.',
            'fix' => 'Clear the wallet local sync state; verify with a small test send first — if it confirms, the indexer (not the connection) is broken.',
            'docs' => 'https://qorinmirror.neocities.org/kb-sync-stuck',
        ],
    ];
}
