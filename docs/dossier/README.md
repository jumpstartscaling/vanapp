# vanapp source dossier

[Source revision](https://github.com/jumpstartscaling/vanapp/commit/f378226cc0986bd68cabefcedce95201763119dd) · GitHub ID 1109319818

This dossier describes the pinned source revision. Runtime behavior requires separate verification.

The [coverage ledger](coverage.json) maps 4 tracked paths at the checked commit. It contains 0 manifest or entry-point matches. Inventory groups describe file types. Behavioral review covers only the operations below.

- [Format commission amounts](https://github.com/jumpstartscaling/vanapp/blob/f378226cc0986bd68cabefcedce95201763119dd/agent-dashboard.php#L4-L4) — The dashboard formats dollar amounts to two decimal places for earned and potential commissions.

## Review path

Start with the [Harris Matrix](HARRIS.md). Follow the [subsystem traces](SUBSYSTEMS.md) for context and the [Atlas](atlas.json) for structured evidence. Check the pinned source before citing a line. Refresh the ledger and anchors together when updating the revision.

## Source review and commands

The [machine-readable review](atlas.json) records the same links and commands under `source_review`. The links below open the source directories at the reviewed commit.

- [Format commission amounts](https://github.com/jumpstartscaling/vanapp/tree/f378226cc0986bd68cabefcedce95201763119dd) · [line 4](https://github.com/jumpstartscaling/vanapp/blob/f378226cc0986bd68cabefcedce95201763119dd/agent-dashboard.php#L4-L4)

### Verification skills

Repository identification, Git tree reconciliation, Dossier verification, Exact-line source review, Harris evidence tracing. Run the following read-only checks from the repository root with the source revision available. Compare the tree with `cdcd1f68233f0b5a865483458cfce2ffe5fdbb50` and the count with 4 tracked entries.

```sh
# Confirm the reviewed tree
git rev-parse f378226cc0986bd68cabefcedce95201763119dd^{tree}
# Count tracked entries
git ls-tree -r -z --name-only f378226cc0986bd68cabefcedce95201763119dd | python3 -c "import sys; print(sys.stdin.buffer.read().count(bytes([0])))"
# Read format commission amounts
git show f378226cc0986bd68cabefcedce95201763119dd:agent-dashboard.php | nl -ba | sed -n '2,6p'
# Check the dossier JSON
python3 -m json.tool docs/dossier/atlas.json >/dev/null && python3 -m json.tool docs/dossier/coverage.json >/dev/null
```
