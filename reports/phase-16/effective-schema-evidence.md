# Effective isolated schema evidence

Captured 2026-12-20 from the disposable Stage 0 MySQL 8.4.13 server after applying checked-in migrations. Central schema: `test_phase16schema_central`; synthetic tenant id `phase16schema`, tenant schema `test_phase16schema`. No shared, UAT or production schema was queried. The synthetic Central tenant descriptor is the only inserted business-shaped row. The evidence contains schema metadata only, no row contents.

## Central schema — `test_phase16schema_central`

Table count: **28**.

### Tables, engine and collation

| Table | Engine | Collation |
|---|---|---|
| `activity_log` | InnoDB | utf8mb4_unicode_ci |
| `audits` | InnoDB | utf8mb4_unicode_ci |
| `central_admins` | InnoDB | utf8mb4_unicode_ci |
| `central_alerts` | InnoDB | utf8mb4_unicode_ci |
| `central_audit_logs` | InnoDB | utf8mb4_unicode_ci |
| `domains` | InnoDB | utf8mb4_unicode_ci |
| `failed_jobs` | InnoDB | utf8mb4_unicode_ci |
| `migrations` | InnoDB | utf8mb4_unicode_ci |
| `model_has_permissions` | InnoDB | utf8mb4_unicode_ci |
| `model_has_roles` | InnoDB | utf8mb4_unicode_ci |
| `permissions` | InnoDB | utf8mb4_unicode_ci |
| `personal_access_tokens` | InnoDB | utf8mb4_unicode_ci |
| `platform_firebase_credentials` | InnoDB | utf8mb4_unicode_ci |
| `role_has_permissions` | InnoDB | utf8mb4_unicode_ci |
| `roles` | InnoDB | utf8mb4_unicode_ci |
| `sms_gateway_configs` | InnoDB | utf8mb4_unicode_ci |
| `sms_messages` | InnoDB | utf8mb4_unicode_ci |
| `sms_webhook_settings` | InnoDB | utf8mb4_unicode_ci |
| `telescope_entries` | InnoDB | utf8mb4_unicode_ci |
| `telescope_entries_tags` | InnoDB | utf8mb4_unicode_ci |
| `telescope_monitoring` | InnoDB | utf8mb4_unicode_ci |
| `tenant_firebase_credentials` | InnoDB | utf8mb4_unicode_ci |
| `tenant_issues` | InnoDB | utf8mb4_unicode_ci |
| `tenant_locations` | InnoDB | utf8mb4_unicode_ci |
| `tenant_lpms_tokens` | InnoDB | utf8mb4_unicode_ci |
| `tenant_task_runs` | InnoDB | utf8mb4_unicode_ci |
| `tenant_user_impersonation_tokens` | InnoDB | utf8mb4_unicode_ci |
| `tenants` | InnoDB | utf8mb4_unicode_ci |

Foreign-key constraints: **18**.

| Table | Constraint | Columns | References | ON UPDATE | ON DELETE |
|---|---|---|---|---|---|
| `central_alerts` | `central_alerts_acknowledged_by_foreign` | `acknowledged_by` | `central_admins(id)` | NO ACTION | SET NULL |
| `central_alerts` | `central_alerts_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |
| `central_audit_logs` | `central_audit_logs_central_admin_id_foreign` | `central_admin_id` | `central_admins(id)` | NO ACTION | SET NULL |
| `domains` | `domains_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |
| `model_has_permissions` | `model_has_permissions_permission_id_foreign` | `permission_id` | `permissions(id)` | NO ACTION | CASCADE |
| `model_has_roles` | `model_has_roles_role_id_foreign` | `role_id` | `roles(id)` | NO ACTION | CASCADE |
| `role_has_permissions` | `role_has_permissions_permission_id_foreign` | `permission_id` | `permissions(id)` | NO ACTION | CASCADE |
| `role_has_permissions` | `role_has_permissions_role_id_foreign` | `role_id` | `roles(id)` | NO ACTION | CASCADE |
| `sms_gateway_configs` | `sms_gateway_configs_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |
| `sms_gateway_configs` | `sms_gateway_configs_updated_by_foreign` | `updated_by` | `central_admins(id)` | NO ACTION | SET NULL |
| `sms_messages` | `sms_messages_sent_by_admin_id_foreign` | `sent_by_admin_id` | `central_admins(id)` | NO ACTION | SET NULL |
| `telescope_entries_tags` | `telescope_entries_tags_entry_uuid_foreign` | `entry_uuid` | `telescope_entries(uuid)` | NO ACTION | CASCADE |
| `tenant_firebase_credentials` | `tenant_firebase_credentials_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |
| `tenant_issues` | `tenant_issues_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |
| `tenant_locations` | `tenant_locations_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |
| `tenant_lpms_tokens` | `tenant_lpms_tokens_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |
| `tenant_task_runs` | `tenant_task_runs_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |
| `tenant_user_impersonation_tokens` | `tenant_user_impersonation_tokens_tenant_id_foreign` | `tenant_id` | `tenants(id)` | CASCADE | CASCADE |

Applied migrations: **23**; last migration: `2026_12_08_000001_drop_vigilance_tables`.

### `SHOW INDEX` and `SHOW CREATE TABLE` evidence

#### `activity_log`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
activity_log	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
activity_log	0	activity_log_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
activity_log	1	activity_log_log_name_created_at_id_index	1	log_name	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_log_name_created_at_id_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_log_name_created_at_id_index	3	id	A	0	NULL	NULL		BTREE			YES	NULL
activity_log	1	activity_log_subject_type_subject_id_created_at_index	1	subject_type	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_subject_type_subject_id_created_at_index	2	subject_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_subject_type_subject_id_created_at_index	3	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_causer_type_causer_id_created_at_index	1	causer_type	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_causer_type_causer_id_created_at_index	2	causer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_causer_type_causer_id_created_at_index	3	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_actor_source_created_at_index	1	actor_source	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_actor_source_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_created_at_id_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_created_at_id_index	2	id	A	0	NULL	NULL		BTREE			YES	NULL
activity_log	1	activity_log_event_index	1	event	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_batch_uuid_index	1	batch_uuid	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `field` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `activity_log_uuid_unique` (`uuid`),
  KEY `activity_log_log_name_created_at_id_index` (`log_name`,`created_at`,`id`),
  KEY `activity_log_subject_type_subject_id_created_at_index` (`subject_type`,`subject_id`,`created_at`),
  KEY `activity_log_causer_type_causer_id_created_at_index` (`causer_type`,`causer_id`,`created_at`),
  KEY `activity_log_actor_source_created_at_index` (`actor_source`,`created_at`),
  KEY `activity_log_created_at_id_index` (`created_at`,`id`),
  KEY `activity_log_event_index` (`event`),
  KEY `activity_log_batch_uuid_index` (`batch_uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `audits`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
audits	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
audits	0	audits_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_auditable_index	1	auditable_type	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_auditable_index	2	auditable_id	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_auditable_index	3	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_index	1	user_type	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_index	2	user_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_index	3	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_source_created_at_index	1	actor_source	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_source_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_created_at_id_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_created_at_id_index	2	id	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_event_index	1	event	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_tags_index	1	tags	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` text COLLATE utf8mb4_unicode_ci,
  `new_values` text COLLATE utf8mb4_unicode_ci,
  `url` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(1023) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `audits_uuid_unique` (`uuid`),
  KEY `audits_auditable_index` (`auditable_type`,`auditable_id`,`created_at`),
  KEY `audits_actor_index` (`user_type`,`user_id`,`created_at`),
  KEY `audits_actor_source_created_at_index` (`actor_source`,`created_at`),
  KEY `audits_created_at_id_index` (`created_at`,`id`),
  KEY `audits_event_index` (`event`),
  KEY `audits_tags_index` (`tags`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `central_admins`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
central_admins	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
central_admins	0	central_admins_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
central_admins	0	central_admins_email_unique	1	email	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `central_admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_super_admin` tinyint(1) NOT NULL DEFAULT '0',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `central_admins_uuid_unique` (`uuid`),
  UNIQUE KEY `central_admins_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `central_alerts`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
central_alerts	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
central_alerts	0	central_alerts_open_key_unique	1	open_key	A	0	NULL	NULL	YES	BTREE			YES	NULL
central_alerts	1	central_alerts_acknowledged_by_foreign	1	acknowledged_by	A	0	NULL	NULL	YES	BTREE			YES	NULL
central_alerts	1	central_alerts_fingerprint_index	1	fingerprint	A	0	NULL	NULL		BTREE			YES	NULL
central_alerts	1	central_alerts_resolved_at_severity_index	1	resolved_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
central_alerts	1	central_alerts_resolved_at_severity_index	2	severity	A	0	NULL	NULL		BTREE			YES	NULL
central_alerts	1	central_alerts_tenant_id_resolved_at_index	1	tenant_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
central_alerts	1	central_alerts_tenant_id_resolved_at_index	2	resolved_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
central_alerts	1	central_alerts_last_seen_at_index	1	last_seen_at	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `central_alerts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` enum('critical','warning','info') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fingerprint` char(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `open_key` char(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `context` json DEFAULT NULL,
  `first_seen_at` timestamp NOT NULL,
  `last_seen_at` timestamp NOT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` bigint unsigned DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `resolved_by` enum('auto','operator') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `central_alerts_open_key_unique` (`open_key`),
  KEY `central_alerts_acknowledged_by_foreign` (`acknowledged_by`),
  KEY `central_alerts_fingerprint_index` (`fingerprint`),
  KEY `central_alerts_resolved_at_severity_index` (`resolved_at`,`severity`),
  KEY `central_alerts_tenant_id_resolved_at_index` (`tenant_id`,`resolved_at`),
  KEY `central_alerts_last_seen_at_index` (`last_seen_at`),
  CONSTRAINT `central_alerts_acknowledged_by_foreign` FOREIGN KEY (`acknowledged_by`) REFERENCES `central_admins` (`id`) ON DELETE SET NULL,
  CONSTRAINT `central_alerts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `central_audit_logs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
central_audit_logs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
central_audit_logs	0	central_audit_logs_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
central_audit_logs	1	central_audit_logs_action_index	1	action	A	0	NULL	NULL		BTREE			YES	NULL
central_audit_logs	1	central_audit_logs_tenant_id_index	1	tenant_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
central_audit_logs	1	central_audit_logs_central_admin_id_created_at_index	1	central_admin_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
central_audit_logs	1	central_audit_logs_central_admin_id_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
central_audit_logs	1	central_audit_logs_created_at_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `central_audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `central_admin_id` bigint unsigned DEFAULT NULL,
  `central_admin_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` json DEFAULT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(512) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `central_audit_logs_uuid_unique` (`uuid`),
  KEY `central_audit_logs_action_index` (`action`),
  KEY `central_audit_logs_tenant_id_index` (`tenant_id`),
  KEY `central_audit_logs_central_admin_id_created_at_index` (`central_admin_id`,`created_at`),
  KEY `central_audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `central_audit_logs_central_admin_id_foreign` FOREIGN KEY (`central_admin_id`) REFERENCES `central_admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `domains`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
domains	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
domains	0	domains_domain_unique	1	domain	A	0	NULL	NULL		BTREE			YES	NULL
domains	1	domains_tenant_id_foreign	1	tenant_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `domains` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `domain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `domains_domain_unique` (`domain`),
  KEY `domains_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `domains_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `failed_jobs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
failed_jobs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
failed_jobs	0	failed_jobs_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `migrations`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
migrations	0	PRIMARY	1	id	A	23	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `model_has_permissions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
model_has_permissions	0	PRIMARY	1	permission_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_permissions	0	PRIMARY	2	model_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_permissions	0	PRIMARY	3	model_type	A	0	NULL	NULL		BTREE			YES	NULL
model_has_permissions	1	model_has_permissions_model_id_model_type_index	1	model_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_permissions	1	model_has_permissions_model_id_model_type_index	2	model_type	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `model_has_roles`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
model_has_roles	0	PRIMARY	1	role_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_roles	0	PRIMARY	2	model_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_roles	0	PRIMARY	3	model_type	A	0	NULL	NULL		BTREE			YES	NULL
model_has_roles	1	model_has_roles_model_id_model_type_index	1	model_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_roles	1	model_has_roles_model_id_model_type_index	2	model_type	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `permissions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
permissions	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
permissions	0	permissions_name_guard_name_unique	1	name	A	0	NULL	NULL		BTREE			YES	NULL
permissions	0	permissions_name_guard_name_unique	2	guard_name	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `personal_access_tokens`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
personal_access_tokens	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
personal_access_tokens	0	personal_access_tokens_token_unique	1	token	A	0	NULL	NULL		BTREE			YES	NULL
personal_access_tokens	1	personal_access_tokens_tokenable_type_tokenable_id_index	1	tokenable_type	A	0	NULL	NULL		BTREE			YES	NULL
personal_access_tokens	1	personal_access_tokens_tokenable_type_tokenable_id_index	2	tokenable_id	A	0	NULL	NULL		BTREE			YES	NULL
personal_access_tokens	1	personal_access_tokens_expires_at_index	1	expires_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `platform_firebase_credentials`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
platform_firebase_credentials	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `platform_firebase_credentials` (
  `id` tinyint unsigned NOT NULL,
  `project_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credentials` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `role_has_permissions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
role_has_permissions	0	PRIMARY	1	permission_id	A	0	NULL	NULL		BTREE			YES	NULL
role_has_permissions	0	PRIMARY	2	role_id	A	0	NULL	NULL		BTREE			YES	NULL
role_has_permissions	1	role_has_permissions_role_id_foreign	1	role_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `roles`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
roles	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
roles	0	roles_name_guard_name_unique	1	name	A	0	NULL	NULL		BTREE			YES	NULL
roles	0	roles_name_guard_name_unique	2	guard_name	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `sms_gateway_configs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
sms_gateway_configs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
sms_gateway_configs	0	sms_gateway_configs_tenant_id_unique	1	tenant_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
sms_gateway_configs	1	sms_gateway_configs_updated_by_foreign	1	updated_by	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `sms_gateway_configs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'smspoh',
  `enabled` tinyint(1) NOT NULL DEFAULT '0',
  `api_key` text COLLATE utf8mb4_unicode_ci,
  `api_secret` text COLLATE utf8mb4_unicode_ci,
  `sender_id` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `delivery_webhook_enabled` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `sms_gateway_configs_tenant_id_unique` (`tenant_id`),
  KEY `sms_gateway_configs_updated_by_foreign` (`updated_by`),
  CONSTRAINT `sms_gateway_configs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `sms_gateway_configs_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `central_admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `sms_messages`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
sms_messages	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
sms_messages	0	sms_messages_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
sms_messages	1	sms_messages_sent_by_admin_id_foreign	1	sent_by_admin_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
sms_messages	1	sms_messages_tenant_id_created_at_index	1	tenant_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
sms_messages	1	sms_messages_tenant_id_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
sms_messages	1	sms_messages_status_created_at_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
sms_messages	1	sms_messages_status_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
sms_messages	1	sms_messages_created_at_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
sms_messages	1	sms_messages_provider_provider_message_id_index	1	provider	A	0	NULL	NULL		BTREE			YES	NULL
sms_messages	1	sms_messages_provider_provider_message_id_index	2	provider_message_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `sms_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` enum('login_otp','registration_otp','test','notification') COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_code` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_id` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'smspoh',
  `config_scope` enum('global','tenant') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','sent','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `provider_message_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `http_status` smallint unsigned DEFAULT NULL,
  `error_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `response` json DEFAULT NULL,
  `sent_by_admin_id` bigint unsigned DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `delivery_status` varchar(24) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_updated_at` datetime DEFAULT NULL,
  `delivery_finished_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sms_messages_uuid_unique` (`uuid`),
  KEY `sms_messages_sent_by_admin_id_foreign` (`sent_by_admin_id`),
  KEY `sms_messages_tenant_id_created_at_index` (`tenant_id`,`created_at`),
  KEY `sms_messages_status_created_at_index` (`status`,`created_at`),
  KEY `sms_messages_created_at_index` (`created_at`),
  KEY `sms_messages_provider_provider_message_id_index` (`provider`,`provider_message_id`),
  CONSTRAINT `sms_messages_sent_by_admin_id_foreign` FOREIGN KEY (`sent_by_admin_id`) REFERENCES `central_admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `sms_webhook_settings`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
sms_webhook_settings	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `sms_webhook_settings` (
  `id` tinyint unsigned NOT NULL,
  `enabled` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `telescope_entries`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
telescope_entries	0	PRIMARY	1	sequence	A	0	NULL	NULL		BTREE			YES	NULL
telescope_entries	0	telescope_entries_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
telescope_entries	1	telescope_entries_batch_id_index	1	batch_id	A	0	NULL	NULL		BTREE			YES	NULL
telescope_entries	1	telescope_entries_family_hash_index	1	family_hash	A	0	NULL	NULL	YES	BTREE			YES	NULL
telescope_entries	1	telescope_entries_created_at_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
telescope_entries	1	telescope_entries_type_should_display_on_index_index	1	type	A	0	NULL	NULL		BTREE			YES	NULL
telescope_entries	1	telescope_entries_type_should_display_on_index_index	2	should_display_on_index	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `telescope_entries` (
  `sequence` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `family_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `should_display_on_index` tinyint(1) NOT NULL DEFAULT '1',
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`sequence`),
  UNIQUE KEY `telescope_entries_uuid_unique` (`uuid`),
  KEY `telescope_entries_batch_id_index` (`batch_id`),
  KEY `telescope_entries_family_hash_index` (`family_hash`),
  KEY `telescope_entries_created_at_index` (`created_at`),
  KEY `telescope_entries_type_should_display_on_index_index` (`type`,`should_display_on_index`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `telescope_entries_tags`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
telescope_entries_tags	0	PRIMARY	1	entry_uuid	A	0	NULL	NULL		BTREE			YES	NULL
telescope_entries_tags	0	PRIMARY	2	tag	A	0	NULL	NULL		BTREE			YES	NULL
telescope_entries_tags	1	telescope_entries_tags_tag_index	1	tag	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `telescope_entries_tags` (
  `entry_uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`entry_uuid`,`tag`),
  KEY `telescope_entries_tags_tag_index` (`tag`),
  CONSTRAINT `telescope_entries_tags_entry_uuid_foreign` FOREIGN KEY (`entry_uuid`) REFERENCES `telescope_entries` (`uuid`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `telescope_monitoring`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
telescope_monitoring	0	PRIMARY	1	tag	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `telescope_monitoring` (
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`tag`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_firebase_credentials`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_firebase_credentials	0	PRIMARY	1	tenant_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_firebase_credentials` (
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `project_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credentials` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`tenant_id`),
  CONSTRAINT `tenant_firebase_credentials_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_issues`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_issues	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_issues	0	tenant_issues_fingerprint_unique	1	fingerprint	A	0	NULL	NULL		BTREE			YES	NULL
tenant_issues	1	tenant_issues_tenant_id_resolved_at_last_seen_at_index	1	tenant_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
tenant_issues	1	tenant_issues_tenant_id_resolved_at_last_seen_at_index	2	resolved_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
tenant_issues	1	tenant_issues_tenant_id_resolved_at_last_seen_at_index	3	last_seen_at	A	0	NULL	NULL		BTREE			YES	NULL
tenant_issues	1	tenant_issues_last_seen_at_index	1	last_seen_at	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_issues` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fingerprint` char(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `source` enum('request','job','command') COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception_class` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `file` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `line` int unsigned DEFAULT NULL,
  `occurrences` int unsigned NOT NULL DEFAULT '1',
  `first_seen_at` timestamp NOT NULL,
  `last_seen_at` timestamp NOT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenant_issues_fingerprint_unique` (`fingerprint`),
  KEY `tenant_issues_tenant_id_resolved_at_last_seen_at_index` (`tenant_id`,`resolved_at`,`last_seen_at`),
  KEY `tenant_issues_last_seen_at_index` (`last_seen_at`),
  CONSTRAINT `tenant_issues_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_locations`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_locations	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_locations	0	tenant_locations_tenant_id_code_unique	1	tenant_id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_locations	0	tenant_locations_tenant_id_code_unique	2	code	A	0	NULL	NULL		BTREE			YES	NULL
tenant_locations	1	tenant_locations_tenant_id_is_active_index	1	tenant_id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_locations	1	tenant_locations_tenant_id_is_active_index	2	is_active	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenant_locations_tenant_id_code_unique` (`tenant_id`,`code`),
  KEY `tenant_locations_tenant_id_is_active_index` (`tenant_id`,`is_active`),
  CONSTRAINT `tenant_locations_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_lpms_tokens`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_lpms_tokens	0	PRIMARY	1	tenant_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_lpms_tokens` (
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rotated_at` timestamp NOT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `last_used_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`tenant_id`),
  CONSTRAINT `tenant_lpms_tokens_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_task_runs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_task_runs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_task_runs	1	tenant_task_runs_tenant_id_task_started_at_index	1	tenant_id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_task_runs	1	tenant_task_runs_tenant_id_task_started_at_index	2	task	A	0	NULL	NULL		BTREE			YES	NULL
tenant_task_runs	1	tenant_task_runs_tenant_id_task_started_at_index	3	started_at	A	0	NULL	NULL		BTREE			YES	NULL
tenant_task_runs	1	tenant_task_runs_status_started_at_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
tenant_task_runs	1	tenant_task_runs_status_started_at_index	2	started_at	A	0	NULL	NULL		BTREE			YES	NULL
tenant_task_runs	1	tenant_task_runs_started_at_index	1	started_at	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_task_runs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `task` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('running','success','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'running',
  `started_at` timestamp NOT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `duration_ms` int unsigned DEFAULT NULL,
  `result` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `error` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_task_runs_tenant_id_task_started_at_index` (`tenant_id`,`task`,`started_at`),
  KEY `tenant_task_runs_status_started_at_index` (`status`,`started_at`),
  KEY `tenant_task_runs_started_at_index` (`started_at`),
  CONSTRAINT `tenant_task_runs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_user_impersonation_tokens`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_user_impersonation_tokens	0	PRIMARY	1	token	A	0	NULL	NULL		BTREE			YES	NULL
tenant_user_impersonation_tokens	1	tenant_user_impersonation_tokens_tenant_id_foreign	1	tenant_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_user_impersonation_tokens` (
  `token` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auth_guard` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`token`),
  KEY `tenant_user_impersonation_tokens_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `tenant_user_impersonation_tokens_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenants`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenants	0	PRIMARY	1	id	A	1	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenants` (
  `id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```
## Tenant schema — `test_phase16schema`

Table count: **65**.

### Tables, engine and collation

| Table | Engine | Collation |
|---|---|---|
| `activity_log` | InnoDB | utf8mb4_unicode_ci |
| `announcement_tier` | InnoDB | utf8mb4_unicode_ci |
| `announcements` | InnoDB | utf8mb4_unicode_ci |
| `audits` | InnoDB | utf8mb4_unicode_ci |
| `categories` | InnoDB | utf8mb4_unicode_ci |
| `chat_messages` | InnoDB | utf8mb4_unicode_ci |
| `chat_threads` | InnoDB | utf8mb4_unicode_ci |
| `customer_audit_logs` | InnoDB | utf8mb4_unicode_ci |
| `customer_otps` | InnoDB | utf8mb4_unicode_ci |
| `customer_relation_types` | InnoDB | utf8mb4_unicode_ci |
| `customer_supports` | InnoDB | utf8mb4_unicode_ci |
| `customers` | InnoDB | utf8mb4_unicode_ci |
| `department_service_history_links` | InnoDB | utf8mb4_unicode_ci |
| `department_service_names` | InnoDB | utf8mb4_unicode_ci |
| `device_tokens` | InnoDB | utf8mb4_unicode_ci |
| `emergency_hotlines` | InnoDB | utf8mb4_unicode_ci |
| `faqs` | InnoDB | utf8mb4_unicode_ci |
| `identity_submissions` | InnoDB | utf8mb4_unicode_ci |
| `invoice_qr_codes` | InnoDB | utf8mb4_unicode_ci |
| `migrations` | InnoDB | utf8mb4_unicode_ci |
| `mobile_login_screens` | InnoDB | utf8mb4_unicode_ci |
| `model_has_permissions` | InnoDB | utf8mb4_unicode_ci |
| `model_has_roles` | InnoDB | utf8mb4_unicode_ci |
| `notification_configurations` | InnoDB | utf8mb4_unicode_ci |
| `notification_events` | InnoDB | utf8mb4_unicode_ci |
| `notification_logs` | InnoDB | utf8mb4_unicode_ci |
| `notification_preferences` | InnoDB | utf8mb4_unicode_ci |
| `notification_role_routes` | InnoDB | utf8mb4_unicode_ci |
| `notification_templates` | InnoDB | utf8mb4_unicode_ci |
| `overviews` | InnoDB | utf8mb4_unicode_ci |
| `permissions` | InnoDB | utf8mb4_unicode_ci |
| `personal_access_tokens` | InnoDB | utf8mb4_unicode_ci |
| `point_ledger_entries` | InnoDB | utf8mb4_unicode_ci |
| `point_transactions` | InnoDB | utf8mb4_unicode_ci |
| `point_types` | InnoDB | utf8mb4_unicode_ci |
| `policies_and_terms` | InnoDB | utf8mb4_unicode_ci |
| `pos_scan_logs` | InnoDB | utf8mb4_unicode_ci |
| `pos_scan_tokens` | InnoDB | utf8mb4_unicode_ci |
| `promotional_contents` | InnoDB | utf8mb4_unicode_ci |
| `qr_scan_logs` | InnoDB | utf8mb4_unicode_ci |
| `redemptions` | InnoDB | utf8mb4_unicode_ci |
| `report_attachments` | InnoDB | utf8mb4_unicode_ci |
| `report_reasons` | InnoDB | utf8mb4_unicode_ci |
| `reports` | InnoDB | utf8mb4_unicode_ci |
| `reward_tier` | InnoDB | utf8mb4_unicode_ci |
| `rewards` | InnoDB | utf8mb4_unicode_ci |
| `role_has_permissions` | InnoDB | utf8mb4_unicode_ci |
| `roles` | InnoDB | utf8mb4_unicode_ci |
| `sessions` | InnoDB | utf8mb4_unicode_ci |
| `settings` | InnoDB | utf8mb4_unicode_ci |
| `tenant_contacts` | InnoDB | utf8mb4_unicode_ci |
| `tenant_profile_idempotency` | InnoDB | utf8mb4_unicode_ci |
| `tenant_profile_publications` | InnoDB | utf8mb4_unicode_ci |
| `tenant_profile_revisions` | InnoDB | utf8mb4_unicode_ci |
| `tenant_profiles` | InnoDB | utf8mb4_unicode_ci |
| `tier_histories` | InnoDB | utf8mb4_unicode_ci |
| `tier_upgrade_policies` | InnoDB | utf8mb4_unicode_ci |
| `tiers` | InnoDB | utf8mb4_unicode_ci |
| `translations` | InnoDB | utf8mb4_unicode_ci |
| `users` | InnoDB | utf8mb4_unicode_ci |
| `wallet_corrections` | InnoDB | utf8mb4_unicode_ci |
| `wallet_references` | InnoDB | utf8mb4_unicode_ci |
| `wallet_refund_reviews` | InnoDB | utf8mb4_unicode_ci |
| `wallet_transactions` | InnoDB | utf8mb4_unicode_ci |
| `wallets` | InnoDB | utf8mb4_unicode_ci |

Foreign-key constraints: **60**.

| Table | Constraint | Columns | References | ON UPDATE | ON DELETE |
|---|---|---|---|---|---|
| `announcement_tier` | `announcement_tier_announcement_id_foreign` | `announcement_id` | `announcements(id)` | NO ACTION | CASCADE |
| `announcement_tier` | `announcement_tier_tier_id_foreign` | `tier_id` | `tiers(id)` | NO ACTION | CASCADE |
| `announcements` | `announcements_category_id_foreign` | `category_id` | `categories(id)` | NO ACTION | SET NULL |
| `categories` | `categories_creator_id_foreign` | `creator_id` | `users(id)` | NO ACTION | SET NULL |
| `chat_messages` | `chat_messages_thread_id_foreign` | `thread_id` | `chat_threads(id)` | NO ACTION | CASCADE |
| `chat_threads` | `chat_threads_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `customer_audit_logs` | `customer_audit_logs_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `customer_audit_logs` | `customer_audit_logs_performed_id_foreign` | `performed_id` | `users(id)` | NO ACTION | SET NULL |
| `customer_otps` | `customer_otps_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `customer_relation_types` | `customer_relation_types_creator_id_foreign` | `creator_id` | `users(id)` | NO ACTION | SET NULL |
| `customer_supports` | `customer_supports_creator_id_foreign` | `creator_id` | `users(id)` | NO ACTION | NO ACTION |
| `customers` | `customers_customer_relation_type_id_foreign` | `customer_relation_type_id` | `customer_relation_types(id)` | NO ACTION | SET NULL |
| `customers` | `customers_primary_customer_id_foreign` | `primary_customer_id` | `customers(id)` | NO ACTION | SET NULL |
| `customers` | `customers_tier_id_foreign` | `tier_id` | `tiers(id)` | NO ACTION | SET NULL |
| `device_tokens` | `device_tokens_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `emergency_hotlines` | `emergency_hotlines_creator_id_foreign` | `creator_id` | `users(id)` | NO ACTION | SET NULL |
| `identity_submissions` | `identity_submissions_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `invoice_qr_codes` | `invoice_qr_codes_claimed_by_customer_id_foreign` | `claimed_by_customer_id` | `customers(id)` | NO ACTION | SET NULL |
| `invoice_qr_codes` | `invoice_qr_codes_point_transaction_id_foreign` | `point_transaction_id` | `point_transactions(id)` | NO ACTION | SET NULL |
| `mobile_login_screens` | `mobile_login_screens_creator_id_foreign` | `creator_id` | `users(id)` | NO ACTION | NO ACTION |
| `model_has_permissions` | `model_has_permissions_permission_id_foreign` | `permission_id` | `permissions(id)` | NO ACTION | CASCADE |
| `model_has_roles` | `model_has_roles_role_id_foreign` | `role_id` | `roles(id)` | NO ACTION | CASCADE |
| `notification_configurations` | `notification_configurations_event_code_foreign` | `event_code` | `notification_events(event_code)` | NO ACTION | CASCADE |
| `notification_logs` | `notification_logs_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `notification_logs` | `notification_logs_initiator_customer_id_foreign` | `initiator_customer_id` | `customers(id)` | NO ACTION | SET NULL |
| `notification_logs` | `notification_logs_user_id_foreign` | `user_id` | `users(id)` | NO ACTION | SET NULL |
| `notification_preferences` | `notification_preferences_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `notification_preferences` | `notification_preferences_event_code_foreign` | `event_code` | `notification_events(event_code)` | NO ACTION | CASCADE |
| `notification_role_routes` | `notification_role_routes_event_code_foreign` | `event_code` | `notification_events(event_code)` | NO ACTION | CASCADE |
| `notification_templates` | `notification_templates_event_code_foreign` | `event_code` | `notification_events(event_code)` | NO ACTION | CASCADE |
| `point_transactions` | `point_transactions_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `policies_and_terms` | `policies_and_terms_creator_id_foreign` | `creator_id` | `users(id)` | NO ACTION | NO ACTION |
| `pos_scan_logs` | `pos_scan_logs_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | SET NULL |
| `pos_scan_tokens` | `pos_scan_tokens_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `pos_scan_tokens` | `pos_scan_tokens_point_transaction_id_foreign` | `point_transaction_id` | `point_transactions(id)` | NO ACTION | SET NULL |
| `redemptions` | `redemptions_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `redemptions` | `redemptions_point_transaction_id_foreign` | `point_transaction_id` | `point_transactions(id)` | NO ACTION | SET NULL |
| `redemptions` | `redemptions_reward_id_foreign` | `reward_id` | `rewards(id)` | NO ACTION | RESTRICT |
| `report_attachments` | `report_attachments_report_id_foreign` | `report_id` | `reports(id)` | NO ACTION | CASCADE |
| `report_reasons` | `report_reasons_creator_id_foreign` | `creator_id` | `users(id)` | NO ACTION | SET NULL |
| `reports` | `reports_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `reports` | `reports_read_by_user_id_foreign` | `read_by_user_id` | `users(id)` | NO ACTION | SET NULL |
| `reward_tier` | `reward_tier_reward_id_foreign` | `reward_id` | `rewards(id)` | NO ACTION | CASCADE |
| `reward_tier` | `reward_tier_tier_id_foreign` | `tier_id` | `tiers(id)` | NO ACTION | CASCADE |
| `rewards` | `rewards_category_id_foreign` | `category_id` | `categories(id)` | NO ACTION | SET NULL |
| `role_has_permissions` | `role_has_permissions_permission_id_foreign` | `permission_id` | `permissions(id)` | NO ACTION | CASCADE |
| `role_has_permissions` | `role_has_permissions_role_id_foreign` | `role_id` | `roles(id)` | NO ACTION | CASCADE |
| `tenant_contacts` | `tenant_contacts_profile_id_foreign` | `profile_id` | `tenant_profiles(id)` | NO ACTION | NO ACTION |
| `tenant_profile_publications` | `tenant_profile_publications_profile_id_foreign` | `profile_id` | `tenant_profiles(id)` | NO ACTION | NO ACTION |
| `tenant_profile_revisions` | `tenant_profile_revisions_profile_id_foreign` | `profile_id` | `tenant_profiles(id)` | NO ACTION | NO ACTION |
| `tier_histories` | `tier_histories_created_by_foreign` | `created_by` | `users(id)` | NO ACTION | SET NULL |
| `tier_histories` | `tier_histories_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `tier_histories` | `tier_histories_from_tier_id_foreign` | `from_tier_id` | `tiers(id)` | NO ACTION | SET NULL |
| `tier_histories` | `tier_histories_to_tier_id_foreign` | `to_tier_id` | `tiers(id)` | NO ACTION | RESTRICT |
| `wallet_corrections` | `wallet_corrections_original_transaction_id_foreign` | `original_transaction_id` | `wallet_transactions(id)` | NO ACTION | CASCADE |
| `wallet_references` | `wallet_references_transaction_id_foreign` | `transaction_id` | `wallet_transactions(id)` | NO ACTION | CASCADE |
| `wallet_refund_reviews` | `wallet_refund_reviews_original_transaction_id_foreign` | `original_transaction_id` | `wallet_transactions(id)` | NO ACTION | RESTRICT |
| `wallet_transactions` | `wallet_transactions_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |
| `wallet_transactions` | `wallet_transactions_wallet_id_foreign` | `wallet_id` | `wallets(id)` | NO ACTION | CASCADE |
| `wallets` | `wallets_customer_id_foreign` | `customer_id` | `customers(id)` | NO ACTION | CASCADE |

Applied migrations: **68**; last migration: `2026_12_18_000300_track_announcement_notifications`.

### `SHOW INDEX` and `SHOW CREATE TABLE` evidence

#### `activity_log`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
activity_log	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
activity_log	0	activity_log_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
activity_log	1	activity_log_log_name_created_at_id_index	1	log_name	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_log_name_created_at_id_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_log_name_created_at_id_index	3	id	A	0	NULL	NULL		BTREE			YES	NULL
activity_log	1	activity_log_subject_type_subject_id_created_at_index	1	subject_type	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_subject_type_subject_id_created_at_index	2	subject_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_subject_type_subject_id_created_at_index	3	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_causer_type_causer_id_created_at_index	1	causer_type	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_causer_type_causer_id_created_at_index	2	causer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_causer_type_causer_id_created_at_index	3	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_actor_source_created_at_index	1	actor_source	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_actor_source_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_created_at_id_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_created_at_id_index	2	id	A	0	NULL	NULL		BTREE			YES	NULL
activity_log	1	activity_log_event_index	1	event	A	0	NULL	NULL	YES	BTREE			YES	NULL
activity_log	1	activity_log_batch_uuid_index	1	batch_uuid	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `field` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `activity_log_uuid_unique` (`uuid`),
  KEY `activity_log_log_name_created_at_id_index` (`log_name`,`created_at`,`id`),
  KEY `activity_log_subject_type_subject_id_created_at_index` (`subject_type`,`subject_id`,`created_at`),
  KEY `activity_log_causer_type_causer_id_created_at_index` (`causer_type`,`causer_id`,`created_at`),
  KEY `activity_log_actor_source_created_at_index` (`actor_source`,`created_at`),
  KEY `activity_log_created_at_id_index` (`created_at`,`id`),
  KEY `activity_log_event_index` (`event`),
  KEY `activity_log_batch_uuid_index` (`batch_uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `announcement_tier`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
announcement_tier	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
announcement_tier	0	announcement_tier_announcement_id_tier_id_unique	1	announcement_id	A	0	NULL	NULL		BTREE			YES	NULL
announcement_tier	0	announcement_tier_announcement_id_tier_id_unique	2	tier_id	A	0	NULL	NULL		BTREE			YES	NULL
announcement_tier	1	announcement_tier_tier_id_index	1	tier_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `announcement_tier` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `announcement_id` bigint unsigned NOT NULL,
  `tier_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `announcement_tier_announcement_id_tier_id_unique` (`announcement_id`,`tier_id`),
  KEY `announcement_tier_tier_id_index` (`tier_id`),
  CONSTRAINT `announcement_tier_announcement_id_foreign` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`) ON DELETE CASCADE,
  CONSTRAINT `announcement_tier_tier_id_foreign` FOREIGN KEY (`tier_id`) REFERENCES `tiers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `announcements`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
announcements	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
announcements	1	announcements_category_id_index	1	category_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
announcements	1	announcements_is_active_index	1	is_active	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `announcements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_my` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_en` longtext COLLATE utf8mb4_unicode_ci,
  `content_my` longtext COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `home_page_image_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `notification_requested_at` timestamp NULL DEFAULT NULL,
  `notification_processed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_category_id_index` (`category_id`),
  KEY `announcements_is_active_index` (`is_active`),
  CONSTRAINT `announcements_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `audits`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
audits	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
audits	0	audits_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_auditable_index	1	auditable_type	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_auditable_index	2	auditable_id	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_auditable_index	3	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_index	1	user_type	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_index	2	user_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_index	3	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_source_created_at_index	1	actor_source	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_actor_source_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_created_at_id_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
audits	1	audits_created_at_id_index	2	id	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_event_index	1	event	A	0	NULL	NULL		BTREE			YES	NULL
audits	1	audits_tags_index	1	tags	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` text COLLATE utf8mb4_unicode_ci,
  `new_values` text COLLATE utf8mb4_unicode_ci,
  `url` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(1023) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `audits_uuid_unique` (`uuid`),
  KEY `audits_auditable_index` (`auditable_type`,`auditable_id`,`created_at`),
  KEY `audits_actor_index` (`user_type`,`user_id`,`created_at`),
  KEY `audits_actor_source_created_at_index` (`actor_source`,`created_at`),
  KEY `audits_created_at_id_index` (`created_at`,`id`),
  KEY `audits_event_index` (`event`),
  KEY `audits_tags_index` (`tags`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `categories`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
categories	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
categories	0	categories_slug_unique	1	slug	A	0	NULL	NULL		BTREE			YES	NULL
categories	1	categories_creator_id_foreign	1	creator_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
categories	1	categories_slug_index	1	slug	A	0	NULL	NULL		BTREE			YES	NULL
categories	1	categories_type_index	1	type	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_en` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_my` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'reward, redemption, point_transaction, announcement',
  `creator_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_creator_id_foreign` (`creator_id`),
  KEY `categories_slug_index` (`slug`),
  KEY `categories_type_index` (`type`),
  CONSTRAINT `categories_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `chat_messages`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
chat_messages	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
chat_messages	0	chat_messages_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
chat_messages	1	chat_messages_thread_id_id_index	1	thread_id	A	0	NULL	NULL		BTREE			YES	NULL
chat_messages	1	chat_messages_thread_id_id_index	2	id	A	0	NULL	NULL		BTREE			YES	NULL
chat_messages	1	chat_messages_sender_type_sender_id_index	1	sender_type	A	0	NULL	NULL		BTREE			YES	NULL
chat_messages	1	chat_messages_sender_type_sender_id_index	2	sender_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `chat_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thread_id` bigint unsigned NOT NULL,
  `sender_type` enum('customer','staff') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_id` bigint unsigned DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'chat',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_messages_uuid_unique` (`uuid`),
  KEY `chat_messages_thread_id_id_index` (`thread_id`,`id`),
  KEY `chat_messages_sender_type_sender_id_index` (`sender_type`,`sender_id`),
  CONSTRAINT `chat_messages_thread_id_foreign` FOREIGN KEY (`thread_id`) REFERENCES `chat_threads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `chat_threads`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
chat_threads	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
chat_threads	0	chat_threads_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
chat_threads	0	chat_threads_customer_id_unique	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
chat_threads	1	chat_threads_last_message_at_index	1	last_message_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
chat_threads	1	chat_threads_status_priority_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
chat_threads	1	chat_threads_status_priority_index	2	priority	A	0	NULL	NULL		BTREE			YES	NULL
chat_threads	1	chat_threads_priority_last_message_at_index	1	priority	A	0	NULL	NULL		BTREE			YES	NULL
chat_threads	1	chat_threads_priority_last_message_at_index	2	last_message_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `chat_threads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `customer_unread_count` int unsigned NOT NULL DEFAULT '0',
  `staff_unread_count` int unsigned NOT NULL DEFAULT '0',
  `status` enum('open','in_progress','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `priority` enum('high','medium','low') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'high',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_threads_uuid_unique` (`uuid`),
  UNIQUE KEY `chat_threads_customer_id_unique` (`customer_id`),
  KEY `chat_threads_last_message_at_index` (`last_message_at`),
  KEY `chat_threads_status_priority_index` (`status`,`priority`),
  KEY `chat_threads_priority_last_message_at_index` (`priority`,`last_message_at`),
  CONSTRAINT `chat_threads_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `customer_audit_logs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
customer_audit_logs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
customer_audit_logs	0	customer_audit_logs_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
customer_audit_logs	1	customer_audit_logs_customer_id_action_index	1	customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
customer_audit_logs	1	customer_audit_logs_customer_id_action_index	2	action	A	0	NULL	NULL		BTREE			YES	NULL
customer_audit_logs	1	customer_audit_logs_performed_id_index	1	performed_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
customer_audit_logs	1	customer_audit_logs_reference_type_reference_id_index	1	reference_type	A	0	NULL	NULL	YES	BTREE			YES	NULL
customer_audit_logs	1	customer_audit_logs_reference_type_reference_id_index	2	reference_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
customer_audit_logs	1	customer_audit_logs_created_at_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
customer_audit_logs	1	customer_audit_logs_customer_name_index	1	customer_name	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `customer_audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `performed_id` bigint unsigned DEFAULT NULL,
  `performed_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_audit_logs_uuid_unique` (`uuid`),
  KEY `customer_audit_logs_customer_id_action_index` (`customer_id`,`action`),
  KEY `customer_audit_logs_performed_id_index` (`performed_id`),
  KEY `customer_audit_logs_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  KEY `customer_audit_logs_created_at_index` (`created_at`),
  KEY `customer_audit_logs_customer_name_index` (`customer_name`),
  CONSTRAINT `customer_audit_logs_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `customer_audit_logs_performed_id_foreign` FOREIGN KEY (`performed_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `customer_otps`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
customer_otps	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
customer_otps	1	customer_otps_phone_purpose_index	1	phone	A	0	NULL	NULL		BTREE			YES	NULL
customer_otps	1	customer_otps_phone_purpose_index	2	purpose	A	0	NULL	NULL		BTREE			YES	NULL
customer_otps	1	customer_otps_expires_at_index	1	expires_at	A	0	NULL	NULL		BTREE			YES	NULL
customer_otps	1	customer_otps_customer_id_index	1	customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `customer_otps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` enum('registration','login','phone_change') COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `attempts` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_otps_phone_purpose_index` (`phone`,`purpose`),
  KEY `customer_otps_expires_at_index` (`expires_at`),
  KEY `customer_otps_customer_id_index` (`customer_id`),
  CONSTRAINT `customer_otps_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `customer_relation_types`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
customer_relation_types	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
customer_relation_types	0	customer_relation_types_name_unique	1	name	A	0	NULL	NULL		BTREE			YES	NULL
customer_relation_types	1	customer_relation_types_creator_id_index	1	creator_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `customer_relation_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `creator_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_relation_types_name_unique` (`name`),
  KEY `customer_relation_types_creator_id_index` (`creator_id`),
  CONSTRAINT `customer_relation_types_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `customer_supports`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
customer_supports	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
customer_supports	0	customer_supports_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
customer_supports	1	customer_supports_creator_id_foreign	1	creator_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `customer_supports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `creator_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_supports_uuid_unique` (`uuid`),
  KEY `customer_supports_creator_id_foreign` (`creator_id`),
  CONSTRAINT `customer_supports_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `customers`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
customers	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
customers	0	customers_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
customers	0	customers_member_code_unique	1	member_code	A	0	NULL	NULL		BTREE			YES	NULL
customers	0	customers_phone_primary_unique	1	phone_primary_key	A	0	NULL	NULL	YES	BTREE			YES	NULL
customers	0	customers_email_primary_unique	1	email_primary_key	A	0	NULL	NULL	YES	BTREE			YES	NULL
customers	1	customers_uuid_index	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
customers	1	customers_member_code_index	1	member_code	A	0	NULL	NULL		BTREE			YES	NULL
customers	1	customers_phone_index	1	phone	A	0	NULL	NULL	YES	BTREE			YES	NULL
customers	1	customers_email_index	1	email	A	0	NULL	NULL	YES	BTREE			YES	NULL
customers	1	customers_tier_id_index	1	tier_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
customers	1	customers_points_balance_index	1	points_balance	A	0	NULL	NULL		BTREE			YES	NULL
customers	1	customers_is_active_index	1	is_active	A	0	NULL	NULL		BTREE			YES	NULL
customers	1	customers_is_suspended_index	1	is_suspended	A	0	NULL	NULL		BTREE			YES	NULL
customers	1	customers_primary_customer_id_index	1	primary_customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
customers	1	customers_customer_relation_type_id_index	1	customer_relation_type_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
customers	1	customers_unlinked_at_index	1	unlinked_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `primary_customer_id` bigint unsigned DEFAULT NULL,
  `customer_relation_type_id` bigint unsigned DEFAULT NULL,
  `family_linked_at` timestamp NULL DEFAULT NULL,
  `unlinked_at` timestamp NULL DEFAULT NULL,
  `unlinked_from_customer_id` bigint unsigned DEFAULT NULL,
  `unlink_reason` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registered_customer_id` bigint unsigned DEFAULT NULL,
  `can_earn_points` tinyint(1) NOT NULL DEFAULT '1',
  `can_redeem_points` tinyint(1) NOT NULL DEFAULT '0',
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_by_type` enum('customer','user','system') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `tier_id` bigint unsigned DEFAULT NULL,
  `points_balance` decimal(12,2) NOT NULL DEFAULT '0.00',
  `lifetime_points` decimal(12,2) NOT NULL DEFAULT '0.00',
  `preferred_language` enum('en','my') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en',
  `registered_at_location_id` bigint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_visit_at` timestamp NULL DEFAULT NULL,
  `is_baby` tinyint(1) NOT NULL DEFAULT '0',
  `emergency_contact_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_deleted_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_suspended` tinyint(1) NOT NULL DEFAULT '0',
  `suspended_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `suspended_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `phone_primary_key` varchar(20) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS ((case when ((`primary_customer_id` is null) and (`deleted_at` is null) and (`unlinked_at` is null)) then `phone` else NULL end)) VIRTUAL,
  `email_primary_key` varchar(255) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS ((case when ((`primary_customer_id` is null) and (`deleted_at` is null) and (`unlinked_at` is null)) then `email` else NULL end)) VIRTUAL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_uuid_unique` (`uuid`),
  UNIQUE KEY `customers_member_code_unique` (`member_code`),
  UNIQUE KEY `customers_phone_primary_unique` (`phone_primary_key`),
  UNIQUE KEY `customers_email_primary_unique` (`email_primary_key`),
  KEY `customers_uuid_index` (`uuid`),
  KEY `customers_member_code_index` (`member_code`),
  KEY `customers_phone_index` (`phone`),
  KEY `customers_email_index` (`email`),
  KEY `customers_tier_id_index` (`tier_id`),
  KEY `customers_points_balance_index` (`points_balance`),
  KEY `customers_is_active_index` (`is_active`),
  KEY `customers_is_suspended_index` (`is_suspended`),
  KEY `customers_primary_customer_id_index` (`primary_customer_id`),
  KEY `customers_customer_relation_type_id_index` (`customer_relation_type_id`),
  KEY `customers_unlinked_at_index` (`unlinked_at`),
  CONSTRAINT `customers_customer_relation_type_id_foreign` FOREIGN KEY (`customer_relation_type_id`) REFERENCES `customer_relation_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `customers_primary_customer_id_foreign` FOREIGN KEY (`primary_customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `customers_tier_id_foreign` FOREIGN KEY (`tier_id`) REFERENCES `tiers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `department_service_history_links`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
department_service_history_links	0	PRIMARY	1	name_key	A	0	NULL	NULL		BTREE			YES	NULL
department_service_history_links	1	department_service_history_links_service_id_index	1	service_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `department_service_history_links` (
  `name_key` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`name_key`),
  KEY `department_service_history_links_service_id_index` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `department_service_names`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
department_service_names	0	PRIMARY	1	name_key	A	0	NULL	NULL		BTREE			YES	NULL
department_service_names	1	department_service_names_service_id_index	1	service_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `department_service_names` (
  `name_key` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`name_key`),
  KEY `department_service_names_service_id_index` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `device_tokens`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
device_tokens	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
device_tokens	0	device_tokens_device_id_unique	1	device_id	A	0	NULL	NULL		BTREE			YES	NULL
device_tokens	1	device_tokens_customer_id_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
device_tokens	1	device_tokens_token_index	1	token	A	0	NULL	NULL		BTREE			YES	NULL
device_tokens	1	device_tokens_platform_is_active_index	1	platform	A	0	NULL	NULL		BTREE			YES	NULL
device_tokens	1	device_tokens_platform_is_active_index	2	is_active	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `device_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `device_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform` enum('ios','android') COLLATE utf8mb4_unicode_ci NOT NULL,
  `app_version` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `device_tokens_device_id_unique` (`device_id`),
  KEY `device_tokens_customer_id_index` (`customer_id`),
  KEY `device_tokens_token_index` (`token`),
  KEY `device_tokens_platform_is_active_index` (`platform`,`is_active`),
  CONSTRAINT `device_tokens_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `emergency_hotlines`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
emergency_hotlines	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
emergency_hotlines	0	emergency_hotlines_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
emergency_hotlines	1	emergency_hotlines_creator_id_foreign	1	creator_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
emergency_hotlines	1	emergency_hotlines_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
emergency_hotlines	1	emergency_hotlines_sort_order_index	1	sort_order	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `emergency_hotlines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_my` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_my` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_show_mobile` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `creator_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `emergency_hotlines_uuid_unique` (`uuid`),
  KEY `emergency_hotlines_creator_id_foreign` (`creator_id`),
  KEY `emergency_hotlines_status_index` (`status`),
  KEY `emergency_hotlines_sort_order_index` (`sort_order`),
  CONSTRAINT `emergency_hotlines_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `faqs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
faqs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
faqs	1	faqs_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `question_my` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer_en` text COLLATE utf8mb4_unicode_ci,
  `answer_my` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_show_mobile` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `identity_submissions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
identity_submissions	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
identity_submissions	0	identity_submissions_customer_id_unique	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
identity_submissions	1	identity_submissions_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `identity_submissions` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `issuing_country` char(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `documents` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviewer_id` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `identity_submissions_customer_id_unique` (`customer_id`),
  KEY `identity_submissions_status_index` (`status`),
  CONSTRAINT `identity_submissions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `invoice_qr_codes`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
invoice_qr_codes	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
invoice_qr_codes	0	invoice_qr_codes_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
invoice_qr_codes	0	invoice_qr_codes_qr_code_unique	1	qr_code	A	0	NULL	NULL		BTREE			YES	NULL
invoice_qr_codes	1	invoice_qr_codes_claimed_by_customer_id_foreign	1	claimed_by_customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
invoice_qr_codes	1	invoice_qr_codes_point_transaction_id_foreign	1	point_transaction_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
invoice_qr_codes	1	invoice_qr_codes_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
invoice_qr_codes	1	invoice_qr_codes_expires_at_index	1	expires_at	A	0	NULL	NULL		BTREE			YES	NULL
invoice_qr_codes	1	invoice_qr_codes_invoice_number_index	1	invoice_number	A	0	NULL	NULL		BTREE			YES	NULL
invoice_qr_codes	1	invoice_qr_codes_location_id_index	1	location_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `invoice_qr_codes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `invoice_number` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `invoice_amount` decimal(12,2) NOT NULL,
  `points_amount` int unsigned NOT NULL,
  `location_id` bigint unsigned DEFAULT NULL,
  `generated_by` bigint unsigned NOT NULL,
  `generated_at` timestamp NOT NULL,
  `claimed_at` timestamp NULL DEFAULT NULL,
  `claimed_by_customer_id` bigint unsigned DEFAULT NULL,
  `point_transaction_id` bigint unsigned DEFAULT NULL,
  `expires_at` timestamp NOT NULL,
  `status` enum('pending','claimed','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_qr_codes_uuid_unique` (`uuid`),
  UNIQUE KEY `invoice_qr_codes_qr_code_unique` (`qr_code`),
  KEY `invoice_qr_codes_claimed_by_customer_id_foreign` (`claimed_by_customer_id`),
  KEY `invoice_qr_codes_point_transaction_id_foreign` (`point_transaction_id`),
  KEY `invoice_qr_codes_status_index` (`status`),
  KEY `invoice_qr_codes_expires_at_index` (`expires_at`),
  KEY `invoice_qr_codes_invoice_number_index` (`invoice_number`),
  KEY `invoice_qr_codes_location_id_index` (`location_id`),
  CONSTRAINT `invoice_qr_codes_claimed_by_customer_id_foreign` FOREIGN KEY (`claimed_by_customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `invoice_qr_codes_point_transaction_id_foreign` FOREIGN KEY (`point_transaction_id`) REFERENCES `point_transactions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `migrations`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
migrations	0	PRIMARY	1	id	A	68	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `mobile_login_screens`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
mobile_login_screens	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
mobile_login_screens	1	mobile_login_screens_creator_id_foreign	1	creator_id	A	0	NULL	NULL		BTREE			YES	NULL
mobile_login_screens	1	mobile_login_screens_sort_order_index	1	sort_order	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `mobile_login_screens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_my` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_my` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `creator_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mobile_login_screens_creator_id_foreign` (`creator_id`),
  KEY `mobile_login_screens_sort_order_index` (`sort_order`),
  CONSTRAINT `mobile_login_screens_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `model_has_permissions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
model_has_permissions	0	PRIMARY	1	permission_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_permissions	0	PRIMARY	2	model_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_permissions	0	PRIMARY	3	model_type	A	0	NULL	NULL		BTREE			YES	NULL
model_has_permissions	1	model_has_permissions_model_id_model_type_index	1	model_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_permissions	1	model_has_permissions_model_id_model_type_index	2	model_type	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `model_has_roles`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
model_has_roles	0	PRIMARY	1	role_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_roles	0	PRIMARY	2	model_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_roles	0	PRIMARY	3	model_type	A	0	NULL	NULL		BTREE			YES	NULL
model_has_roles	1	model_has_roles_model_id_model_type_index	1	model_id	A	0	NULL	NULL		BTREE			YES	NULL
model_has_roles	1	model_has_roles_model_id_model_type_index	2	model_type	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `notification_configurations`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
notification_configurations	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
notification_configurations	0	notification_configurations_event_code_unique	1	event_code	A	0	NULL	NULL		BTREE			YES	NULL
notification_configurations	0	notification_configurations_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `notification_configurations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority` enum('low','medium','high') COLLATE utf8mb4_unicode_ci NOT NULL,
  `frequency` enum('once','per_request','realtime','scheduled') COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_configurable` tinyint(1) NOT NULL DEFAULT '0',
  `default_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `threshold_config` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_configurations_event_code_unique` (`event_code`),
  UNIQUE KEY `notification_configurations_uuid_unique` (`uuid`),
  CONSTRAINT `notification_configurations_event_code_foreign` FOREIGN KEY (`event_code`) REFERENCES `notification_events` (`event_code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `notification_events`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
notification_events	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
notification_events	0	notification_events_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
notification_events	0	notification_events_event_code_unique	1	event_code	A	0	NULL	NULL		BTREE			YES	NULL
notification_events	1	notification_events_audience_index	1	audience	A	0	NULL	NULL		BTREE			YES	NULL
notification_events	1	notification_events_routing_scope_index	1	routing_scope	A	0	NULL	NULL	YES	BTREE			YES	NULL
notification_events	1	notification_events_is_active_index	1	is_active	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `notification_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `legacy_event_no` tinyint unsigned DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `trigger_condition` text COLLATE utf8mb4_unicode_ci,
  `channels` json DEFAULT NULL,
  `routing_scope` enum('initiating_user_only','primary_only','primary_and_transacting_non_primary','all_active_users','ticket_submitter_only','audit_subject_only','staff_dashboard') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `audience` enum('customer','staff') COLLATE utf8mb4_unicode_ci NOT NULL,
  `staff_routing_target` enum('support','fraud','audit','marketing') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_events_uuid_unique` (`uuid`),
  UNIQUE KEY `notification_events_event_code_unique` (`event_code`),
  KEY `notification_events_audience_index` (`audience`),
  KEY `notification_events_routing_scope_index` (`routing_scope`),
  KEY `notification_events_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `notification_logs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
notification_logs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
notification_logs	0	notification_logs_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
notification_logs	1	notification_logs_customer_id_index	1	customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
notification_logs	1	notification_logs_channel_index	1	channel	A	0	NULL	NULL		BTREE			YES	NULL
notification_logs	1	notification_logs_type_index	1	type	A	0	NULL	NULL		BTREE			YES	NULL
notification_logs	1	notification_logs_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
notification_logs	1	notification_logs_created_at_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
notification_logs	1	notification_logs_event_code_index	1	event_code	A	0	NULL	NULL	YES	BTREE			YES	NULL
notification_logs	1	notification_logs_user_id_index	1	user_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
notification_logs	1	notification_logs_initiator_customer_id_index	1	initiator_customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
notification_logs	1	notification_logs_read_at_index	1	read_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `notification_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `channel` enum('email','push','sms','in_app','dashboard') COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `routing_scope` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `initiator_customer_id` bigint unsigned DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_my` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_en` text COLLATE utf8mb4_unicode_ci,
  `content_my` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','sent','failed','bounced') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `sent_at` timestamp NULL DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_logs_uuid_unique` (`uuid`),
  KEY `notification_logs_customer_id_index` (`customer_id`),
  KEY `notification_logs_channel_index` (`channel`),
  KEY `notification_logs_type_index` (`type`),
  KEY `notification_logs_status_index` (`status`),
  KEY `notification_logs_created_at_index` (`created_at`),
  KEY `notification_logs_event_code_index` (`event_code`),
  KEY `notification_logs_user_id_index` (`user_id`),
  KEY `notification_logs_initiator_customer_id_index` (`initiator_customer_id`),
  KEY `notification_logs_read_at_index` (`read_at`),
  CONSTRAINT `notification_logs_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notification_logs_initiator_customer_id_foreign` FOREIGN KEY (`initiator_customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `notification_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `notification_preferences`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
notification_preferences	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
notification_preferences	0	notification_preferences_customer_id_event_code_unique	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
notification_preferences	0	notification_preferences_customer_id_event_code_unique	2	event_code	A	0	NULL	NULL		BTREE			YES	NULL
notification_preferences	1	notification_preferences_event_code_foreign	1	event_code	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `notification_preferences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `event_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `enabled` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_preferences_customer_id_event_code_unique` (`customer_id`,`event_code`),
  KEY `notification_preferences_event_code_foreign` (`event_code`),
  CONSTRAINT `notification_preferences_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notification_preferences_event_code_foreign` FOREIGN KEY (`event_code`) REFERENCES `notification_events` (`event_code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `notification_role_routes`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
notification_role_routes	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
notification_role_routes	0	notification_role_routes_event_code_role_name_unique	1	event_code	A	0	NULL	NULL		BTREE			YES	NULL
notification_role_routes	0	notification_role_routes_event_code_role_name_unique	2	role_name	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `notification_role_routes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_role_routes_event_code_role_name_unique` (`event_code`,`role_name`),
  CONSTRAINT `notification_role_routes_event_code_foreign` FOREIGN KEY (`event_code`) REFERENCES `notification_events` (`event_code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `notification_templates`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
notification_templates	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
notification_templates	0	notification_templates_event_code_locale_unique	1	event_code	A	0	NULL	NULL		BTREE			YES	NULL
notification_templates	0	notification_templates_event_code_locale_unique	2	locale	A	0	NULL	NULL		BTREE			YES	NULL
notification_templates	0	notification_templates_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `notification_templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` enum('en','my') COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `variables` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_templates_event_code_locale_unique` (`event_code`,`locale`),
  UNIQUE KEY `notification_templates_uuid_unique` (`uuid`),
  CONSTRAINT `notification_templates_event_code_foreign` FOREIGN KEY (`event_code`) REFERENCES `notification_events` (`event_code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `overviews`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
overviews	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
overviews	0	overviews_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `overviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_my` text COLLATE utf8mb4_unicode_ci,
  `address` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contacts` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `overviews_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `permissions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
permissions	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
permissions	0	permissions_name_guard_name_unique	1	name	A	0	NULL	NULL		BTREE			YES	NULL
permissions	0	permissions_name_guard_name_unique	2	guard_name	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `personal_access_tokens`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
personal_access_tokens	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
personal_access_tokens	0	personal_access_tokens_token_unique	1	token	A	0	NULL	NULL		BTREE			YES	NULL
personal_access_tokens	1	personal_access_tokens_tokenable_type_tokenable_id_index	1	tokenable_type	A	0	NULL	NULL		BTREE			YES	NULL
personal_access_tokens	1	personal_access_tokens_tokenable_type_tokenable_id_index	2	tokenable_id	A	0	NULL	NULL		BTREE			YES	NULL
personal_access_tokens	1	personal_access_tokens_expires_at_index	1	expires_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `point_ledger_entries`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
point_ledger_entries	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
point_ledger_entries	1	point_ledger_entries_debit_tx_id_index	1	debit_tx_id	A	0	NULL	NULL		BTREE			YES	NULL
point_ledger_entries	1	point_ledger_entries_credit_tx_id_index	1	credit_tx_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `point_ledger_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `debit_tx_id` bigint unsigned NOT NULL,
  `credit_tx_id` bigint unsigned NOT NULL,
  `points_consumed` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `point_ledger_entries_debit_tx_id_index` (`debit_tx_id`),
  KEY `point_ledger_entries_credit_tx_id_index` (`credit_tx_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `point_transactions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
point_transactions	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
point_transactions	0	point_transactions_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
point_transactions	1	point_transactions_customer_id_type_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
point_transactions	1	point_transactions_customer_id_type_index	2	type	A	0	NULL	NULL		BTREE			YES	NULL
point_transactions	1	point_transactions_customer_id_created_at_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
point_transactions	1	point_transactions_customer_id_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
point_transactions	1	point_transactions_expires_at_expired_at_index	1	expires_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
point_transactions	1	point_transactions_expires_at_expired_at_index	2	expired_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
point_transactions	1	point_transactions_reference_type_reference_id_index	1	reference_type	A	0	NULL	NULL	YES	BTREE			YES	NULL
point_transactions	1	point_transactions_reference_type_reference_id_index	2	reference_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
point_transactions	1	point_transactions_created_by_index	1	created_by	A	0	NULL	NULL	YES	BTREE			YES	NULL
point_transactions	1	point_transactions_department_index	1	department	A	0	NULL	NULL	YES	BTREE			YES	NULL
point_transactions	1	point_transactions_earned_by_customer_id_index	1	earned_by_customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `point_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `earned_by_customer_id` bigint unsigned DEFAULT NULL,
  `type` enum('earn','redeem','adjust_add','adjust_deduct','expire','transfer_out','transfer_in','refund','recharge') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('success','auto') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'success',
  `points` decimal(12,2) NOT NULL,
  `balance_after` decimal(12,2) NOT NULL,
  `reference_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formula` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tier_multiplier` decimal(8,5) DEFAULT NULL,
  `location_id` bigint unsigned DEFAULT NULL,
  `description_en` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_my` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  `is_cancelled` tinyint(1) NOT NULL DEFAULT '0',
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `adjustment_reason` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `point_transactions_uuid_unique` (`uuid`),
  KEY `point_transactions_customer_id_type_index` (`customer_id`,`type`),
  KEY `point_transactions_customer_id_created_at_index` (`customer_id`,`created_at`),
  KEY `point_transactions_expires_at_expired_at_index` (`expires_at`,`expired_at`),
  KEY `point_transactions_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  KEY `point_transactions_created_by_index` (`created_by`),
  KEY `point_transactions_department_index` (`department`),
  KEY `point_transactions_earned_by_customer_id_index` (`earned_by_customer_id`),
  CONSTRAINT `point_transactions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `point_types`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
point_types	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
point_types	1	point_types_direction_is_active_index	1	direction	A	0	NULL	NULL		BTREE			YES	NULL
point_types	1	point_types_direction_is_active_index	2	is_active	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `point_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_en` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_my` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direction` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `point_types_direction_is_active_index` (`direction`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `policies_and_terms`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
policies_and_terms	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
policies_and_terms	1	policies_and_terms_creator_id_foreign	1	creator_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
policies_and_terms	1	policies_and_terms_type_index	1	type	A	0	NULL	NULL		BTREE			YES	NULL
policies_and_terms	1	policies_and_terms_type_status_index	1	type	A	0	NULL	NULL		BTREE			YES	NULL
policies_and_terms	1	policies_and_terms_type_status_index	2	status	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `policies_and_terms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_my` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `version` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issued_date` datetime DEFAULT NULL,
  `expire_date` datetime DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `type` enum('policy','term') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'policy',
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_my` text COLLATE utf8mb4_unicode_ci,
  `content_en` text COLLATE utf8mb4_unicode_ci,
  `content_my` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creator_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `policies_and_terms_creator_id_foreign` (`creator_id`),
  KEY `policies_and_terms_type_index` (`type`),
  KEY `policies_and_terms_type_status_index` (`type`,`status`),
  CONSTRAINT `policies_and_terms_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `pos_scan_logs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
pos_scan_logs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
pos_scan_logs	1	pos_scan_logs_scan_type_index	1	scan_type	A	0	NULL	NULL		BTREE			YES	NULL
pos_scan_logs	1	pos_scan_logs_customer_id_index	1	customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
pos_scan_logs	1	pos_scan_logs_result_index	1	result	A	0	NULL	NULL		BTREE			YES	NULL
pos_scan_logs	1	pos_scan_logs_created_at_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `pos_scan_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `scan_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_content` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `result` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `result_message` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pos_scan_logs_scan_type_index` (`scan_type`),
  KEY `pos_scan_logs_customer_id_index` (`customer_id`),
  KEY `pos_scan_logs_result_index` (`result`),
  KEY `pos_scan_logs_created_at_index` (`created_at`),
  CONSTRAINT `pos_scan_logs_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `pos_scan_tokens`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
pos_scan_tokens	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
pos_scan_tokens	0	pos_scan_tokens_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
pos_scan_tokens	0	pos_scan_tokens_token_unique	1	token	A	0	NULL	NULL		BTREE			YES	NULL
pos_scan_tokens	1	pos_scan_tokens_customer_id_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
pos_scan_tokens	1	pos_scan_tokens_expires_at_index	1	expires_at	A	0	NULL	NULL		BTREE			YES	NULL
pos_scan_tokens	1	pos_scan_tokens_point_transaction_id_index	1	point_transaction_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `pos_scan_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `point_transaction_id` bigint unsigned DEFAULT NULL,
  `expires_at` timestamp NOT NULL,
  `consumed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pos_scan_tokens_uuid_unique` (`uuid`),
  UNIQUE KEY `pos_scan_tokens_token_unique` (`token`),
  KEY `pos_scan_tokens_customer_id_index` (`customer_id`),
  KEY `pos_scan_tokens_expires_at_index` (`expires_at`),
  KEY `pos_scan_tokens_point_transaction_id_index` (`point_transaction_id`),
  CONSTRAINT `pos_scan_tokens_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pos_scan_tokens_point_transaction_id_foreign` FOREIGN KEY (`point_transaction_id`) REFERENCES `point_transactions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `promotional_contents`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
promotional_contents	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
promotional_contents	1	promotional_contents_type_index	1	type	A	0	NULL	NULL	YES	BTREE			YES	NULL
promotional_contents	1	promotional_contents_sort_order_index	1	sort_order	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `promotional_contents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `promotional_contents_type_index` (`type`),
  KEY `promotional_contents_sort_order_index` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `qr_scan_logs`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
qr_scan_logs	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
qr_scan_logs	1	qr_scan_logs_scan_type_index	1	scan_type	A	0	NULL	NULL		BTREE			YES	NULL
qr_scan_logs	1	qr_scan_logs_customer_id_index	1	customer_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
qr_scan_logs	1	qr_scan_logs_scanned_by_index	1	scanned_by	A	0	NULL	NULL	YES	BTREE			YES	NULL
qr_scan_logs	1	qr_scan_logs_created_at_index	1	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `qr_scan_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `scan_type` enum('member_lookup','claim_points','validate_redemption') COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_content` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `scanned_by` bigint unsigned DEFAULT NULL,
  `location_id` bigint unsigned DEFAULT NULL,
  `result` enum('success','invalid','expired','already_used','not_found') COLLATE utf8mb4_unicode_ci NOT NULL,
  `result_message` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_info` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `qr_scan_logs_scan_type_index` (`scan_type`),
  KEY `qr_scan_logs_customer_id_index` (`customer_id`),
  KEY `qr_scan_logs_scanned_by_index` (`scanned_by`),
  KEY `qr_scan_logs_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `redemptions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
redemptions	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
redemptions	0	redemptions_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
redemptions	0	redemptions_qr_code_unique	1	qr_code	A	0	NULL	NULL		BTREE			YES	NULL
redemptions	0	redemptions_b_id_unique	1	b_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
redemptions	1	redemptions_reward_id_foreign	1	reward_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
redemptions	1	redemptions_point_transaction_id_foreign	1	point_transaction_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
redemptions	1	redemptions_customer_id_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
redemptions	1	redemptions_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
redemptions	1	redemptions_qr_expires_at_index	1	qr_expires_at	A	0	NULL	NULL		BTREE			YES	NULL
redemptions	1	redemptions_customer_id_kind_status_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
redemptions	1	redemptions_customer_id_kind_status_index	2	kind	A	0	NULL	NULL		BTREE			YES	NULL
redemptions	1	redemptions_customer_id_kind_status_index	3	status	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `redemptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `b_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `reward_id` bigint unsigned DEFAULT NULL,
  `kind` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'catalog_reward',
  `points_spent` int unsigned NOT NULL,
  `qr_code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_payload` text COLLATE utf8mb4_unicode_ci,
  `qr_expires_at` timestamp NOT NULL,
  `status` enum('pending','validated','expired','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `validated_at` timestamp NULL DEFAULT NULL,
  `validated_by` bigint unsigned DEFAULT NULL,
  `validated_at_location_id` bigint unsigned DEFAULT NULL,
  `point_transaction_id` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `callback_attempts` int unsigned NOT NULL DEFAULT '0',
  `callback_failed_attempts` int unsigned NOT NULL DEFAULT '0',
  `last_callback_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `redemptions_uuid_unique` (`uuid`),
  UNIQUE KEY `redemptions_qr_code_unique` (`qr_code`),
  UNIQUE KEY `redemptions_b_id_unique` (`b_id`),
  KEY `redemptions_reward_id_foreign` (`reward_id`),
  KEY `redemptions_point_transaction_id_foreign` (`point_transaction_id`),
  KEY `redemptions_customer_id_index` (`customer_id`),
  KEY `redemptions_status_index` (`status`),
  KEY `redemptions_qr_expires_at_index` (`qr_expires_at`),
  KEY `redemptions_customer_id_kind_status_index` (`customer_id`,`kind`,`status`),
  CONSTRAINT `redemptions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `redemptions_point_transaction_id_foreign` FOREIGN KEY (`point_transaction_id`) REFERENCES `point_transactions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `redemptions_reward_id_foreign` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `report_attachments`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
report_attachments	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
report_attachments	0	report_attachments_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
report_attachments	1	report_attachments_report_id_index	1	report_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `report_attachments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `report_id` bigint unsigned NOT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `report_attachments_uuid_unique` (`uuid`),
  KEY `report_attachments_report_id_index` (`report_id`),
  CONSTRAINT `report_attachments_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `report_reasons`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
report_reasons	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
report_reasons	0	report_reasons_key_unique	1	key	A	0	NULL	NULL		BTREE			YES	NULL
report_reasons	1	report_reasons_creator_id_foreign	1	creator_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
report_reasons	1	report_reasons_is_active_index	1	is_active	A	0	NULL	NULL		BTREE			YES	NULL
report_reasons	1	report_reasons_sort_order_index	1	sort_order	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `report_reasons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value_my` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `creator_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `report_reasons_key_unique` (`key`),
  KEY `report_reasons_creator_id_foreign` (`creator_id`),
  KEY `report_reasons_is_active_index` (`is_active`),
  KEY `report_reasons_sort_order_index` (`sort_order`),
  CONSTRAINT `report_reasons_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `reports`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
reports	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
reports	0	reports_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
reports	1	reports_read_by_user_id_foreign	1	read_by_user_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
reports	1	reports_customer_id_status_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
reports	1	reports_customer_id_status_index	2	status	A	0	NULL	NULL		BTREE			YES	NULL
reports	1	reports_status_priority_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
reports	1	reports_status_priority_index	2	priority	A	0	NULL	NULL		BTREE			YES	NULL
reports	1	reports_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `issue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'report',
  `status` enum('open','in_progress','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `priority` enum('high','medium','low') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'high',
  `read_at` timestamp NULL DEFAULT NULL,
  `read_by_user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reports_uuid_unique` (`uuid`),
  KEY `reports_read_by_user_id_foreign` (`read_by_user_id`),
  KEY `reports_customer_id_status_index` (`customer_id`,`status`),
  KEY `reports_status_priority_index` (`status`,`priority`),
  KEY `reports_status_index` (`status`),
  CONSTRAINT `reports_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reports_read_by_user_id_foreign` FOREIGN KEY (`read_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `reward_tier`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
reward_tier	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
reward_tier	0	reward_tier_reward_id_tier_id_unique	1	reward_id	A	0	NULL	NULL		BTREE			YES	NULL
reward_tier	0	reward_tier_reward_id_tier_id_unique	2	tier_id	A	0	NULL	NULL		BTREE			YES	NULL
reward_tier	1	reward_tier_tier_id_index	1	tier_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `reward_tier` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reward_id` bigint unsigned NOT NULL,
  `tier_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reward_tier_reward_id_tier_id_unique` (`reward_id`,`tier_id`),
  KEY `reward_tier_tier_id_index` (`tier_id`),
  CONSTRAINT `reward_tier_reward_id_foreign` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reward_tier_tier_id_foreign` FOREIGN KEY (`tier_id`) REFERENCES `tiers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `rewards`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
rewards	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
rewards	0	rewards_reward_id_unique	1	reward_id	A	0	NULL	NULL		BTREE			YES	NULL
rewards	1	rewards_category_id_index	1	category_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
rewards	1	rewards_points_required_index	1	points_required	A	0	NULL	NULL		BTREE			YES	NULL
rewards	1	rewards_valid_from_valid_until_index	1	valid_from	A	0	NULL	NULL	YES	BTREE			YES	NULL
rewards	1	rewards_valid_from_valid_until_index	2	valid_until	A	0	NULL	NULL	YES	BTREE			YES	NULL
rewards	1	rewards_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `rewards` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reward_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_my` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_my` text COLLATE utf8mb4_unicode_ci,
  `points_required` int unsigned NOT NULL COMMENT 'Discount',
  `image_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `stock_quantity` int unsigned DEFAULT NULL COMMENT 'Redeem Count',
  `valid_from` datetime DEFAULT NULL,
  `valid_until` datetime DEFAULT NULL,
  `status` enum('pending','published','unpublished','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `is_baby` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `redemption_instructions_en` text COLLATE utf8mb4_unicode_ci,
  `redemption_instructions_my` text COLLATE utf8mb4_unicode_ci,
  `terms_and_conditions_en` longtext COLLATE utf8mb4_unicode_ci,
  `terms_and_conditions_my` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rewards_reward_id_unique` (`reward_id`),
  KEY `rewards_category_id_index` (`category_id`),
  KEY `rewards_points_required_index` (`points_required`),
  KEY `rewards_valid_from_valid_until_index` (`valid_from`,`valid_until`),
  KEY `rewards_status_index` (`status`),
  CONSTRAINT `rewards_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `role_has_permissions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
role_has_permissions	0	PRIMARY	1	permission_id	A	0	NULL	NULL		BTREE			YES	NULL
role_has_permissions	0	PRIMARY	2	role_id	A	0	NULL	NULL		BTREE			YES	NULL
role_has_permissions	1	role_has_permissions_role_id_foreign	1	role_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `roles`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
roles	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
roles	0	roles_name_guard_name_unique	1	name	A	0	NULL	NULL		BTREE			YES	NULL
roles	0	roles_name_guard_name_unique	2	guard_name	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `sessions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
sessions	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
sessions	1	sessions_user_id_index	1	user_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
sessions	1	sessions_last_activity_index	1	last_activity	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `settings`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
settings	0	PRIMARY	1	id	A	1	NULL	NULL		BTREE			YES	NULL
settings	0	settings_group_key_unique	1	group	A	1	NULL	NULL		BTREE			YES	NULL
settings	0	settings_group_key_unique	2	key	A	1	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `logs` text COLLATE utf8mb4_unicode_ci,
  `type` enum('string','integer','decimal','boolean','json') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_group_key_unique` (`group`,`key`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_contacts`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_contacts	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_contacts	0	tenant_contacts_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
tenant_contacts	1	tenant_contacts_profile_id_slug_index	1	profile_id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_contacts	1	tenant_contacts_profile_id_slug_index	2	slug	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `profile_id` bigint unsigned NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_my` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_my` text COLLATE utf8mb4_unicode_ci,
  `address` text COLLATE utf8mb4_unicode_ci,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phones` json NOT NULL,
  `emails` json NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `version` bigint unsigned NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenant_contacts_uuid_unique` (`uuid`),
  KEY `tenant_contacts_profile_id_slug_index` (`profile_id`,`slug`),
  CONSTRAINT `tenant_contacts_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `tenant_profiles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_profile_idempotency`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_profile_idempotency	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profile_idempotency	0	profile_idempotency_unique	1	scope	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profile_idempotency	0	profile_idempotency_unique	2	actor	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profile_idempotency	0	profile_idempotency_unique	3	operation	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profile_idempotency	0	profile_idempotency_unique	4	key	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_profile_idempotency` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `scope` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actor` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `operation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `result` json DEFAULT NULL,
  `expires_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `profile_idempotency_unique` (`scope`,`actor`,`operation`,`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_profile_publications`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_profile_publications	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profile_publications	0	tenant_profile_publications_profile_id_version_unique	1	profile_id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profile_publications	0	tenant_profile_publications_profile_id_version_unique	2	version	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_profile_publications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `profile_id` bigint unsigned NOT NULL,
  `version` bigint unsigned NOT NULL,
  `source_version` bigint unsigned NOT NULL,
  `snapshot` json NOT NULL,
  `published_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `published_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenant_profile_publications_profile_id_version_unique` (`profile_id`,`version`),
  CONSTRAINT `tenant_profile_publications_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `tenant_profiles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_profile_revisions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_profile_revisions	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profile_revisions	1	tenant_profile_revisions_profile_id_foreign	1	profile_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_profile_revisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `profile_id` bigint unsigned NOT NULL,
  `target_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actor_scope` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actor_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `version` bigint unsigned NOT NULL,
  `before` json DEFAULT NULL,
  `after` json DEFAULT NULL,
  `reason` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notify_requested` tinyint(1) NOT NULL DEFAULT '0',
  `notification_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_requested',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_profile_revisions_profile_id_foreign` (`profile_id`),
  CONSTRAINT `tenant_profile_revisions_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `tenant_profiles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tenant_profiles`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tenant_profiles	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profiles	0	tenant_profiles_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
tenant_profiles	0	tenant_profiles_primary_slot_unique	1	primary_slot	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tenant_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_my` text COLLATE utf8mb4_unicode_ci,
  `address` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `primary_slot` tinyint unsigned DEFAULT NULL,
  `version` bigint unsigned NOT NULL DEFAULT '1',
  `publication_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenant_profiles_uuid_unique` (`uuid`),
  UNIQUE KEY `tenant_profiles_primary_slot_unique` (`primary_slot`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tier_histories`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tier_histories	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tier_histories	0	tier_histories_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
tier_histories	1	tier_histories_from_tier_id_foreign	1	from_tier_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
tier_histories	1	tier_histories_created_by_foreign	1	created_by	A	0	NULL	NULL	YES	BTREE			YES	NULL
tier_histories	1	tier_histories_customer_id_effective_date_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
tier_histories	1	tier_histories_customer_id_effective_date_index	2	effective_date	A	0	NULL	NULL		BTREE			YES	NULL
tier_histories	1	tier_histories_to_tier_id_index	1	to_tier_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tier_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `from_tier_id` bigint unsigned DEFAULT NULL,
  `to_tier_id` bigint unsigned NOT NULL,
  `trigger_reason` enum('registration_qualification','points_achieved','points_lost','service_combination','annual_spend','manual') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'points_achieved',
  `lifetime_points_at_upgrade` decimal(15,2) NOT NULL DEFAULT '0.00',
  `effective_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tier_histories_uuid_unique` (`uuid`),
  KEY `tier_histories_from_tier_id_foreign` (`from_tier_id`),
  KEY `tier_histories_created_by_foreign` (`created_by`),
  KEY `tier_histories_customer_id_effective_date_index` (`customer_id`,`effective_date`),
  KEY `tier_histories_to_tier_id_index` (`to_tier_id`),
  CONSTRAINT `tier_histories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tier_histories_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tier_histories_from_tier_id_foreign` FOREIGN KEY (`from_tier_id`) REFERENCES `tiers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tier_histories_to_tier_id_foreign` FOREIGN KEY (`to_tier_id`) REFERENCES `tiers` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tier_upgrade_policies`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tier_upgrade_policies	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tier_upgrade_policies` (
  `id` tinyint unsigned NOT NULL,
  `mode` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `minimums` json NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `tiers`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
tiers	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
tiers	0	tiers_slug_unique	1	slug	A	0	NULL	NULL		BTREE			YES	NULL
tiers	1	tiers_min_points_index	1	min_points	A	0	NULL	NULL		BTREE			YES	NULL
tiers	1	tiers_sort_order_index	1	sort_order	A	0	NULL	NULL		BTREE			YES	NULL
tiers	1	tiers_is_active_index	1	is_active	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `tiers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_en` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_my` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_points` int unsigned NOT NULL DEFAULT '0',
  `points_multiplier` decimal(6,5) NOT NULL DEFAULT '1.00000',
  `benefits_en` json DEFAULT NULL,
  `benefits_my` json DEFAULT NULL,
  `terms_and_conditions_en` longtext COLLATE utf8mb4_unicode_ci,
  `terms_and_conditions_my` longtext COLLATE utf8mb4_unicode_ci,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `logs` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `points_expiry_days` smallint unsigned DEFAULT NULL,
  `wallet_expiry_days` smallint unsigned DEFAULT NULL,
  `icon_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `card_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tiers_slug_unique` (`slug`),
  KEY `tiers_min_points_index` (`min_points`),
  KEY `tiers_sort_order_index` (`sort_order`),
  KEY `tiers_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `translations`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
translations	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
translations	0	translations_group_key_locale_unique	1	group	A	0	NULL	NULL		BTREE			YES	NULL
translations	0	translations_group_key_locale_unique	2	key	A	0	NULL	NULL		BTREE			YES	NULL
translations	0	translations_group_key_locale_unique	3	locale	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `translations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` enum('en','my') COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `translations_group_key_locale_unique` (`group`,`key`,`locale`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `users`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
users	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
users	0	users_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
users	0	users_email_unique	1	email	A	0	NULL	NULL		BTREE			YES	NULL
users	1	users_uuid_index	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
users	1	users_role_index	1	role	A	0	NULL	NULL		BTREE			YES	NULL
users	1	users_is_active_index	1	is_active	A	0	NULL	NULL		BTREE			YES	NULL
users	1	users_deleted_at_index	1	deleted_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cashier',
  `location_id` bigint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `preferred_language` enum('en','my') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_uuid_unique` (`uuid`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_uuid_index` (`uuid`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`),
  KEY `users_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `wallet_corrections`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
wallet_corrections	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_corrections	0	wallet_corrections_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
wallet_corrections	0	wallet_corrections_reference_id_unique	1	reference_id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_corrections	1	wallet_corrections_original_transaction_id_status_index	1	original_transaction_id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_corrections	1	wallet_corrections_original_transaction_id_status_index	2	status	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `wallet_corrections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_transaction_id` bigint unsigned NOT NULL,
  `wallet_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `reference_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'wallet_transaction',
  `reference_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bill_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correction_type` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_amount` decimal(14,2) NOT NULL,
  `corrected_amount` decimal(14,2) NOT NULL,
  `difference_amount` decimal(14,2) NOT NULL,
  `original_values` json NOT NULL,
  `corrected_values` json NOT NULL,
  `reason` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `requested_by` bigint unsigned NOT NULL,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `review_reason` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallet_corrections_uuid_unique` (`uuid`),
  UNIQUE KEY `wallet_corrections_reference_id_unique` (`reference_id`),
  KEY `wallet_corrections_original_transaction_id_status_index` (`original_transaction_id`,`status`),
  CONSTRAINT `wallet_corrections_original_transaction_id_foreign` FOREIGN KEY (`original_transaction_id`) REFERENCES `wallet_transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `wallet_references`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
wallet_references	0	PRIMARY	1	reference	A	0	NULL	NULL		BTREE			YES	NULL
wallet_references	1	wallet_references_transaction_id_foreign	1	transaction_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `wallet_references` (
  `reference` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`reference`),
  KEY `wallet_references_transaction_id_foreign` (`transaction_id`),
  CONSTRAINT `wallet_references_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `wallet_transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `wallet_refund_reviews`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
wallet_refund_reviews	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_refund_reviews	0	wallet_refund_reviews_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
wallet_refund_reviews	0	wallet_refund_reviews_hold_transaction_id_unique	1	hold_transaction_id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_refund_reviews	0	wallet_refund_reviews_reference_id_unique	1	reference_id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_refund_reviews	0	wallet_refund_reviews_refund_transaction_id_unique	1	refund_transaction_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_refund_reviews	0	wallet_refund_reviews_counter_refund_reference_unique	1	counter_refund_reference	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_refund_reviews	0	wallet_refund_reviews_reserved_payment_id_unique	1	reserved_payment_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_refund_reviews	1	wallet_refund_reviews_original_transaction_id_foreign	1	original_transaction_id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_refund_reviews	1	wallet_refund_reviews_bill_reference_index	1	bill_reference	A	0	NULL	NULL		BTREE			YES	NULL
wallet_refund_reviews	1	wallet_refund_reviews_status_index	1	status	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `wallet_refund_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wallet_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `original_transaction_id` bigint unsigned NOT NULL,
  `hold_transaction_id` bigint unsigned NOT NULL,
  `refund_transaction_id` bigint unsigned DEFAULT NULL,
  `reference_type` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'wallet_transaction',
  `reference_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bill_reference` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wallet_amount` decimal(14,2) NOT NULL,
  `cash_amount` decimal(14,2) NOT NULL,
  `points_redeemed` decimal(14,2) NOT NULL DEFAULT '0.00',
  `points_earned` decimal(14,2) NOT NULL DEFAULT '0.00',
  `points_spent` decimal(14,2) NOT NULL DEFAULT '0.00',
  `points_to_restore` decimal(14,2) NOT NULL DEFAULT '0.00',
  `points_to_recover` decimal(14,2) NOT NULL DEFAULT '0.00',
  `points_restored` decimal(14,2) NOT NULL DEFAULT '0.00',
  `points_recovered` decimal(14,2) NOT NULL DEFAULT '0.00',
  `reason` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `requested_by` bigint unsigned DEFAULT NULL,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `review_reason` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `counter_refund_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `reserved_payment_id` bigint unsigned GENERATED ALWAYS AS (if((`status` in (_utf8mb4'rejected',_utf8mb4'cancelled')),NULL,`original_transaction_id`)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallet_refund_reviews_uuid_unique` (`uuid`),
  UNIQUE KEY `wallet_refund_reviews_hold_transaction_id_unique` (`hold_transaction_id`),
  UNIQUE KEY `wallet_refund_reviews_reference_id_unique` (`reference_id`),
  UNIQUE KEY `wallet_refund_reviews_refund_transaction_id_unique` (`refund_transaction_id`),
  UNIQUE KEY `wallet_refund_reviews_counter_refund_reference_unique` (`counter_refund_reference`),
  UNIQUE KEY `wallet_refund_reviews_reserved_payment_id_unique` (`reserved_payment_id`),
  KEY `wallet_refund_reviews_original_transaction_id_foreign` (`original_transaction_id`),
  KEY `wallet_refund_reviews_bill_reference_index` (`bill_reference`),
  KEY `wallet_refund_reviews_status_index` (`status`),
  CONSTRAINT `wallet_refund_reviews_original_transaction_id_foreign` FOREIGN KEY (`original_transaction_id`) REFERENCES `wallet_transactions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `wallet_transactions`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
wallet_transactions	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_transactions	0	wallet_transactions_uuid_unique	1	uuid	A	0	NULL	NULL		BTREE			YES	NULL
wallet_transactions	0	wallet_transactions_reference_unique	1	reference	A	0	NULL	NULL		BTREE			YES	NULL
wallet_transactions	0	wallet_transactions_counter_refund_reference_unique	1	counter_refund_reference	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	0	wallet_transactions_expired_credit_uuid_unique	1	expired_credit_uuid	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	0	wallet_transactions_correction_id_unique	1	correction_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	0	wallet_transactions_reference_id_unique	1	reference_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	0	wallet_completed_reversal_unique	1	completed_reversal_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_customer_id_created_at_index	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_customer_id_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_type_created_at_index	1	type	A	0	NULL	NULL		BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_type_created_at_index	2	created_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_bill_reference_index	1	bill_reference	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_created_by_index	1	created_by	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_wallet_id_expires_at_index	1	wallet_id	A	0	NULL	NULL		BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_wallet_id_expires_at_index	2	expires_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	1	wallet_transactions_expires_at_index	1	expires_at	A	0	NULL	NULL	YES	BTREE			YES	NULL
wallet_transactions	1	wallet_reversal_lookup	1	reverses_wallet_transaction_id	A	0	NULL	NULL	YES	BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `wallet_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wallet_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `balance_after` decimal(14,2) NOT NULL,
  `bill_amount` decimal(14,2) DEFAULT NULL,
  `points_discount_amount` decimal(14,2) DEFAULT NULL,
  `cash_amount` decimal(14,2) DEFAULT NULL,
  `points_redeemed` int unsigned NOT NULL DEFAULT '0',
  `points_earned` int unsigned NOT NULL DEFAULT '0',
  `redeem_point_transaction_id` bigint unsigned DEFAULT NULL,
  `earn_point_transaction_id` bigint unsigned DEFAULT NULL,
  `reference` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bill_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bill_details` json DEFAULT NULL,
  `reverses_wallet_transaction_id` bigint unsigned DEFAULT NULL,
  `counter_refund_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `remaining_amount` decimal(14,2) DEFAULT NULL,
  `expired_credit_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correction_id` bigint unsigned DEFAULT NULL,
  `reference_id` varchar(100) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS (`reference`) STORED,
  `reference_type` varchar(32) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS ((case `type` when _utf8mb4'topup' then _utf8mb4'wallet_topup' when _utf8mb4'pay_bill' then _utf8mb4'bill_payment' when _utf8mb4'refund' then if((json_extract(`bill_details`,_utf8mb4'$.review_uuid') is null),_utf8mb4'wallet_refund',_utf8mb4'wallet_refund_review') when _utf8mb4'expire' then _utf8mb4'wallet_transaction' else _utf8mb4'wallet_correction' end)) STORED,
  `completed_reversal_id` bigint unsigned GENERATED ALWAYS AS (if((json_unquote(json_extract(`bill_details`,_utf8mb4'$.status')) = _utf8mb4'supervisor_review'),NULL,`reverses_wallet_transaction_id`)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallet_transactions_uuid_unique` (`uuid`),
  UNIQUE KEY `wallet_transactions_reference_unique` (`reference`),
  UNIQUE KEY `wallet_transactions_counter_refund_reference_unique` (`counter_refund_reference`),
  UNIQUE KEY `wallet_transactions_expired_credit_uuid_unique` (`expired_credit_uuid`),
  UNIQUE KEY `wallet_transactions_correction_id_unique` (`correction_id`),
  UNIQUE KEY `wallet_transactions_reference_id_unique` (`reference_id`),
  UNIQUE KEY `wallet_completed_reversal_unique` (`completed_reversal_id`),
  KEY `wallet_transactions_customer_id_created_at_index` (`customer_id`,`created_at`),
  KEY `wallet_transactions_type_created_at_index` (`type`,`created_at`),
  KEY `wallet_transactions_bill_reference_index` (`bill_reference`),
  KEY `wallet_transactions_created_by_index` (`created_by`),
  KEY `wallet_transactions_wallet_id_expires_at_index` (`wallet_id`,`expires_at`),
  KEY `wallet_transactions_expires_at_index` (`expires_at`),
  KEY `wallet_reversal_lookup` (`reverses_wallet_transaction_id`),
  CONSTRAINT `wallet_transactions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wallet_transactions_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

#### `wallets`

`SHOW INDEX`

```text
Table	Non_unique	Key_name	Seq_in_index	Column_name	Collation	Cardinality	Sub_part	Packed	Null	Index_type	Comment	Index_comment	Visible	Expression
wallets	0	PRIMARY	1	id	A	0	NULL	NULL		BTREE			YES	NULL
wallets	0	wallets_customer_id_unique	1	customer_id	A	0	NULL	NULL		BTREE			YES	NULL
```

`SHOW CREATE TABLE`

```sql
CREATE TABLE `wallets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `balance` decimal(14,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallets_customer_id_unique` (`customer_id`),
  CONSTRAINT `wallets_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```
