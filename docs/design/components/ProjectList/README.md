# ProjectList

Projects as an ls -la listing: permissions, name, one-line description.

- Markup: `.om-ls` containing one `<a>` per project with `.perm`, `.name` and a description span.
- Directories (`drwxr-xr-x`, name ending `/`) are projects on this site; a symlink (`lrwxr-xr-x`, name ending `↗`, description starting `->`) leaves the site, e.g. PhpDevKits, where the SDKs live.
- Descriptions are lowercase, one line, no full stop. Mark unfinished work `[wip]` in `yellow`.
- Under 600px the permissions column hides and rows stack.
