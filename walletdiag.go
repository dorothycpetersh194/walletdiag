// Package walletdiag maps the wallet error codes Windows users hit most
// often (0x80070005 access denied, JSON-RPC -32603 internal error and
// -32001 timed out) to short remediation hints, so sync tooling can report
// something more useful than a bare code.
package walletdiag

import "fmt"

// Error codes commonly observed in desktop wallet logs.
const (
	CodeAccessDenied = 0x80070005
	CodeServerFailed = -32603
	CodeRPCTimeout   = -32001
)

// Hint is a human-readable remediation suggestion for an error code.
type Hint struct {
	Code    int
	Summary string
	Checks  []string
}

// Explain returns a remediation hint for the given wallet error code.
// Unknown codes are returned with a generic summary and no checks.
func Explain(code int) Hint {
	switch code {
	case CodeAccessDenied:
		return Hint{code, "Windows denied file access to wallet data.", []string{
			"Run the wallet as the same Windows user that owns %LOCALAPPDATA%.",
			"Add an antivirus exclusion for the wallet data folder.",
		}}
	case CodeServerFailed:
		return Hint{code, "JSON-RPC server reported an internal failure.", []string{
			"Re-point the RPC endpoint to a healthy public node, then resync.",
		}}
	case CodeRPCTimeout:
		return Hint{code, "JSON-RPC request timed out.", []string{
			"Check node latency and local firewall rules, then resync.",
		}}
	default:
		return Hint{code, fmt.Sprintf("no specific advice for error %d", code), nil}
	}
}
