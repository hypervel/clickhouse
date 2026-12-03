<?php

declare(strict_types=1);

namespace Hypervel\ClickHouse\Facades;

use Closure;
use Generator;
use Hypervel\ClickHouse\ClickHouseManager;
use Hypervel\ClickHouse\Connection;
use Hypervel\ClickHouse\Query\Builder;
use Hypervel\ClickHouse\Query\InsertOptions;
use Hypervel\ClickHouse\Query\InsertResult;
use Hypervel\ClickHouse\Query\QueryOptions;
use Hypervel\ClickHouse\Query\RawStream;
use Hypervel\ClickHouse\Query\Result;
use Hypervel\ClickHouse\Query\ResultStream;
use Hypervel\Database\Query\Builder as BaseBuilder;
use Hypervel\Support\Facades\Facade;
use stdClass;
use UnitEnum;

/**
 * @method static Connection connection(UnitEnum|string|null $name = null)
 * @method static Builder query()
 * @method static Builder table(Closure|BaseBuilder|UnitEnum|string $table, ?string $as = null)
 * @method static array<int, stdClass> select(string $query, array $bindings = [], bool $useReadPdo = true, array $fetchUsing = [])
 * @method static mixed selectOne(string $query, array $bindings = [], bool $useReadPdo = true)
 * @method static mixed scalar(string $query, array $bindings = [], bool $useReadPdo = true)
 * @method static Result selectResult(string $sql, array $bindings = [], bool $useReadPdo = true, ?QueryOptions $options = null)
 * @method static ResultStream selectStream(string $sql, array $bindings = [], bool $useReadPdo = true, ?QueryOptions $options = null)
 * @method static Generator<int, stdClass> cursor(string $query, array $bindings = [], bool $useReadPdo = true, array $fetchUsing = [])
 * @method static RawStream streamFormat(string $sql, string $format, array $bindings = [], bool $useReadPdo = true, ?QueryOptions $options = null)
 * @method static Result statementResult(string $sql, array $bindings = [], ?QueryOptions $options = null)
 * @method static Result insertResult(string $sql, array $bindings = [], ?QueryOptions $options = null, ?InsertOptions $insertOptions = null)
 * @method static bool insert(string $query, array $bindings = [])
 * @method static InsertResult insertRows(string $sql, iterable|Closure $rows, array $columns = [], ?InsertOptions $insertOptions = null, ?QueryOptions $options = null)
 * @method static InsertResult insertFormat(string $sql, mixed $source, string $format, ?InsertOptions $insertOptions = null, ?QueryOptions $options = null)
 * @method static string insertRowsWithoutWaiting(string $sql, iterable|Closure $rows, array $columns = [], ?InsertOptions $insertOptions = null, ?QueryOptions $options = null)
 * @method static bool statement(string $query, array $bindings = [])
 * @method static int affectingStatement(string $query, array $bindings = [])
 * @method static bool unprepared(string $query)
 * @method static mixed session(Closure $callback, int $timeout = 60)
 * @method static bool cancelQuery(string $queryId)
 * @method static string getServerVersion()
 * @method static bool ping()
 *
 * @see ClickHouseManager
 * @see Connection
 */
class ClickHouse extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'clickhouse';
    }
}
