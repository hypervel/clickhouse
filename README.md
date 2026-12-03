# Hypervel ClickHouse

ClickHouse database integration for Hypervel, using its normal database connections and query builder.

Documentation: [ClickHouse](clickhouse.md)

## Installation

See the [installation instructions](clickhouse.md#requirements-and-installation) to install `hypervel/clickhouse` from this repository. Hypervel discovers the service provider automatically.

Configure a `clickhouse` driver under `database.connections`, then use the normal database API:

```php
use Hypervel\Support\Facades\DB;

$events = DB::connection('clickhouse')
    ->table('events')
    ->prewhere('tenant_id', $tenantId)
    ->where('occurred_at', '>=', $since)
    ->get();
```

## Differences From Laravel

- [Array predicate operands](clickhouse.md#array-predicates) remain complete ClickHouse values instead of being reduced to their first member. `whereIn()` retains Laravel's scalar-list API.
- Database operations that ClickHouse cannot honor, such as transactions and row locks, are unsupported rather than approximated.

## License and Attribution

This package is proprietary; see [LICENSE.md](LICENSE.md). Its query builder, grammar, and tests include code derived from `laravel-clickhouse`, adapted directly for Hypervel rather than tracking its compatibility layers. The original MIT notice is retained in [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md).
