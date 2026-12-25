# Foundix WordPress workspace

This directory will contain Foundix-owned WordPress theme and plugin source only. WordPress core, uploads, database dumps, secrets, and environment-specific configuration must not be committed.

Initial target:
- `wp-content/themes/foundix/` — the Foundix agency Block Theme.
- `wp-content/plugins/foundix-core/` — portable custom post types and business functionality.

Use LocalWP for local development. Do not connect this workspace to production until the migration acceptance checklist is complete.

See [the migration plan](../documentation/wordpress-migration-plan.md) for architecture and release gates.
