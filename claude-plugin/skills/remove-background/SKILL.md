---
name: remove-background
description: Remove the background from images with the ZEXIIE tools. Use when the user asks to cut out a subject, remove or replace a background, or make a transparent PNG.
---

# Remove backgrounds with ZEXIIE

Use the `zexiie` MCP tools.

1. For one image, call `remove_background` with `image_url` (a public web address) or `image_base64`.
   - Start with `size: "preview"` (up to 0.25 megapixels; it uses free previews first). Use `size: "auto"` for full size only when the user wants the final file, because it costs 1 credit.
   - `format`: `png` (default) or `webp` keep the see-through background. `jpg` needs `bg_color`.
   - To put a colour behind the subject, add `bg_color` (for example `"ffffff"`).
2. If the reply says the job is still working, wait a few seconds and call `get_cutout_job` with the id.
3. For many images, call `start_cutout_job` for each one, then `get_cutout_job` for each id.
4. Save the image the tool returns to a file when the user is working with files, and tell them where it is.
5. If a tool says there are no credits left, call `get_account` and tell the user how many credits and free previews they have. Keys are requested at https://zexiie.com/api.
