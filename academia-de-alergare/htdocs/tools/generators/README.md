# Generators (reference only)

`gen_comp.py`, `gen_common.py`, `gen_gallery.py`, `gen_util.py` produced the first draft of
`components-conversion.html`, `components-content.html`, `404.html` and `multumim.html`.

**The HTML in `site/` has been hand-edited since (tokens moved to `css/tokens.css`, icons
swapped to `data-icon` inlines, links re-targeted) and is now the source of truth. Do not
re-run these scripts blindly: they would overwrite those edits.** Keep them only to see how
the markup was assembled or to copy a snippet. They write to relative paths and no longer
depend on any scratchpad folder.
