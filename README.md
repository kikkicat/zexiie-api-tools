# ZEXIIE API tools

Background removal for your apps, your AI agents and your WordPress site.

- **API:** `https://api.zexiie.com`. It works like the remove.bg API: change the address and the key, and your code keeps working. Full guide: https://zexiie.com/api
- **MCP server:** `https://api.zexiie.com/mcp`, for Claude, ChatGPT, Cursor, VS Code and other AI tools.
- **WordPress plugin:** [`wordpress/zexiie-background-remover`](wordpress/zexiie-background-remover)
- **Claude Code plugin:** [`claude-plugin`](claude-plugin)

Every key gets 50 free previews a month. [Request a key](https://zexiie.com/api#key).

## MCP server

Address: `https://api.zexiie.com/mcp` (Streamable HTTP). Send your key as `Authorization: Bearer YOUR_ZEXIIE_KEY`.

| Tool | What it does |
| --- | --- |
| `remove_background` | Cuts the subject out of an image and returns the cut-out. |
| `start_cutout_job` | Starts a cut-out without waiting and returns a job id. Can call your webhook when it ends. |
| `get_cutout_job` | Returns the job's status, or the finished image. |
| `get_account` | Shows credits left and free previews left this month. |

**Claude Code**

```bash
claude mcp add --transport http zexiie https://api.zexiie.com/mcp --header "Authorization: Bearer YOUR_ZEXIIE_KEY"
```

Or install the plugin, which adds the server and a short guide for Claude. Set `ZEXIIE_API_KEY` in your environment first, then run these inside Claude Code:

```
/plugin marketplace add kikkicat/zexiie-api-tools
/plugin install zexiie@zexiie
```

**Cursor and others** (`mcp.json`):

```json
{
  "mcpServers": {
    "zexiie": {
      "url": "https://api.zexiie.com/mcp",
      "headers": { "Authorization": "Bearer YOUR_ZEXIIE_KEY" }
    }
  }
}
```

VS Code uses `"servers"` in place of `"mcpServers"` and adds `"type": "http"`.

## Privacy

Images are sent to the ZEXIIE API only when you ask for a cut-out. See https://zexiie.com/privacy.

## Licence

The WordPress plugin is GPLv2 or later. Everything else is MIT. See [LICENSE](LICENSE).
