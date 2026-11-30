<?php

namespace GCWorld\ORM\Abstracts;

use Exception;
use GCWorld\Database\Database;
use GCWorld\Interfaces\CommonInterface;
use GCWorld\Interfaces\Database\DatabaseInterface;
use GCWorld\ORM\Audit;
use GCWorld\ORM\CommonLoader;
use GCWorld\ORM\Config;
use GCWorld\ORM\Interfaces\AuditInterface;
use GCWorld\ORM\Interfaces\DirectSingleInterface;
use GCWorld\ORM\ORMException;
use GCWorld\ORM\ORMLogger;
use PDO;
use Redis;
use Throwable;

/**
 * Class DirectSingle.
 *
 * @SuppressWarnings("PHPMD.DevelopmentCodeFragment")
 */
abstract class DirectSingle implements DirectSingleInterface
{
    /**
     * Here for reference, will be created in child objects automatically.
     *
     * @var array<string, array<string, mixed>>
     */
    public static array $dbInfo = [];

    /**
     * @var \GCWorld\Common\Common|CommonInterface
     */
    protected $_common;

    /**
     * Set this in the event your class needs a non-standard DB.
     *
     * @var string|null
     */
    protected ?string $_dbName = null;

    /**
     * @var \GCWorld\Database\Database|DatabaseInterface
     */
    protected ?DatabaseInterface $_db = null;

    /**
     * Set this in the event your class needs a non-standard Cache.
     */
    protected string $_cacheName = 'default';

    /**
     * Set to false if you want to omit this object from your memory cache all together.
     */
    protected bool $_canCache = true;

    /**
     * TTL for cache items.  -1 = disabled.
     */
    protected int $_cacheTTL = 60;

    /**
     * Set this to false in your class when you don't want to auto re-cache after a purge.
     */
    protected bool $_canCacheAfterPurge = true;

    /**
     * @var Redis|null
     */
    protected $_cache;

    /**
     * @var list<string>
     */
    protected array $_changed = [];

    /**
     * @var list<string>
     */
    protected array $_lastChanged = [];

    /**
     * Set this to false in your class when you don't want to log changes.
     *
     * @var bool
     */
    protected bool $_audit = true;

    protected bool $_transactionalAudit = false;

    /**
     * @var ?string
     */
    protected ?string $_auditHandler = null;

    /**
     * The last audit object will be set to this upon audit completion.
     *
     * @var AuditInterface|null
     */
    protected ?AuditInterface $_lastAuditObject;

    /**
     * Setting this to true will enable insert on duplicate key update features.
     * This also includes not throwing an error on 0 id construct.
     *
     * @var bool
     */
    protected bool $_canInsert = false;

    /**
     * Used for reference and to reduce constant check calls.
     *
     * @var string
     */
    protected string $myName;

    /**
     * @var string
     */
    protected string $table_name;

    protected string $primary_name;

    /**
     * @param mixed|null                $primary_id
     * @param array<string, mixed>|null $defaults
     * @param string|null               $overrideTableName
     *
     * @throws ORMException
     */
    protected function __construct(
        mixed $primary_id = null,
        ?array $defaults = null,
        ?string $overrideTableName = null
    ) {
        $cLogger             = ORMLogger::getLogger();
        $this->myName        = \get_class($this);
        $this->table_name    = $overrideTableName ?? \constant($this->myName . '::CLASS_TABLE');
        $this->primary_name  = \constant($this->myName . '::CLASS_PRIMARY');
        $this->_common       = CommonLoader::getCommon();

        $cLogger->info('ORM: DS: ' . $this->table_name, \func_get_args());
        $this->_db    = $this->_common->getDatabase($this->_dbName);
        $this->_cache = $this->_common->getCache($this->_cacheName);

        if (null !== $primary_id && !\is_scalar($primary_id)) {
            $cLogger->info('ORM: DS: ' . $this->table_name . ': Primary ID is not scalar', \debug_backtrace());

            throw new ORMException('Primary ID is not scalar');
        }

        $cachable = $this->_canCache
            && !empty($this->_cache)
            && $this->_cacheTTL >= 0
            && !empty($primary_id);

        if ($cachable) {
            $blob = $this->_cache->hGet($this->myName, 'key_' . $primary_id);
            $cLogger->info('ORM: DS: ' . $this->table_name . ': Cache1: Blob Acquired', [
                'key'  => $this->myName,
                'hash' => 'key_' . $primary_id,
                'blob' => $blob,
            ]);
            if (!empty($blob)) {
                $cLogger->info('ORM: DS: ' . $this->table_name . ': Cache1: Blob is not empty');

                try {
                    // Suppressed intentionally: host error handlers may escalate unserialize warnings into fatal app-level errors.
                    $data = @\unserialize($blob, ['allowed_classes' => false]);
                } catch (Exception $e) {
                    $data = null;
                }
                if (
                    \is_array($data)
                    && $this->_cacheTTL > 0
                    && (!isset($data['ORM_TIME']) || $data['ORM_TIME'] < \time())
                ) {
                    $cLogger->info('ORM: DS: ' . $this->table_name . ': Cache1: Data is Expired');
                    $data = null;
                }

                if (!empty($data) && \is_array($data)) {
                    $cLogger->info('ORM: DS: ' . $this->table_name . ': Cache1: Data is Good');
                    unset($data['ORM_TIME']); // This is our field

                    $fields = \array_keys(static::$dbInfo);
                    if (\count($fields) == \count($data)) {
                        $cLogger->info('ORM: DS: ' . $this->table_name . ': Cache1: Count Matches');
                        // $properties = array_keys(get_object_vars($this));
                        foreach ($data as $k => $v) {
                            if (\in_array($k, $fields)) {
                                $this->{$k} = $v;
                            }
                        }
                        $cLogger->info('ORM: DS: ' . $this->table_name . ': Cache1: All Good!');

                        return;
                    }
                    $cLogger->info('ORM: DS: ' . $this->table_name . ': Cache1: Count does not match', [
                        $fields,
                        $data,
                    ]);
                }
                // If we made it here, the blob is garbage, delete it
                $this->_cache->hDel($this->myName, 'key_' . $primary_id);
            }
        } else {
            $cLogger->info('ORM: DS: Cache1: ' . $this->table_name . ': Bad Options', [
                $this->_canCache,
                !empty($this->_cache),
                $this->_cacheTTL >= 0,
                !empty($primary_id),
                $primary_id,
            ]);
        }

        $cLogger->info('ORM: DS: Cache1: ' . $this->table_name . ': Exiting Routine');
        if (!empty($primary_id)) {
            if (\defined($this->myName . '::SQL')) {
                $sql = \constant($this->myName . '::SQL');
            } else {
                $tmp = ($cachable ? 'SQL_NO_CACHE' : '');
                $sql = "SELECT {$tmp} * FROM {$this->table_name} WHERE {$this->primary_name} = :id";
            }
            $cLogger->info('ORM: DS: SELECT: ' . $this->table_name . ': Start', [
                'sql' => $sql,
                'id'  => $primary_id,
            ]);

            $qry = $this->_db->prepare($sql);
            $qry->execute([':id' => $primary_id]);
            $defaults = $qry->fetch(PDO::FETCH_ASSOC);
            $qry->closeCursor();
            unset($qry);
            if (!\is_array($defaults)) {
                $cLogger->info('ORM: DS: SELECT: ' . $this->table_name . ': Data Not Found');
                if (!$this->_canInsert) {
                    $cConfig = new Config();
                    $config  = $cConfig->getConfig();
                    if (isset($config['options']['enable_backtrace']) && $config['options']['enable_backtrace']) {
                        // Intentional opt-in developer diagnostic output; disabled unless explicitly enabled in config.
                        \debug_print_backtrace();
                        if (\function_exists('d')) {
                            d(\func_get_args());
                        }
                    } else {
                        $cLogger->info('ORM: DS: SELECT: ' . $this->table_name . ': Backtrace', [
                            'args'  => \func_get_args(),
                            'trace' => \debug_backtrace(),
                        ]);
                    }

                    throw new ORMException($this->myName . ' Construct Failed');
                }
            } else {
                $cLogger->info('ORM: DS: SELECT: ' . $this->table_name . ': Select Success', $defaults);
            }
        }

        if (\is_array($defaults)) {
            $fields = \array_keys(static::$dbInfo);
            foreach ($defaults as $k => $v) {
                if (\in_array($k, $fields)) {
                    $this->{$k} = $v;
                }
            }
        }
        if ($cachable) {
            $cLogger->info('ORM: DS: SELECT: ' . $this->table_name . ': Can Cache');
            if ($primary_id > 0) {
                $this->setCacheData();
            }
        }
    }

    /**
     * @return bool
     */
    public function save(): bool
    {
        if (empty($this->_changed)) {
            return false;
        }

        $save_hook = \method_exists($this, 'saveHook');
        if ($this->_transactionalAudit && ($this->_audit || $save_hook) && !empty($this->_auditHandler)) {
            $db = $this->_db;
            if (!$db instanceof Database || !\method_exists($db, 'transactional')) {
                throw new ORMException('Transactional auditing requires Database::transactional()');
            }
            if ($db->getAttribute(PDO::ATTR_ERRMODE) !== PDO::ERRMODE_EXCEPTION) {
                throw new ORMException('Transactional auditing requires PDO exception mode');
            }

            $handler = new $this->_auditHandler($this->_common);
            if (!$handler instanceof Audit) {
                throw new ORMException('Transactional auditing requires a GCWorld ORM Audit handler');
            }

            $primaryId = $this->{$this->primary_name};
            try {
                [$before, $after, $audit] = $db->transactional(
                    fn (): array => $this->persistChanges($save_hook, $handler),
                );
            } catch (Throwable $failure) {
                $this->{$this->primary_name} = $primaryId;
                throw $failure;
            }
        } else {
            [$before, $after, $audit] = $this->persistChanges($save_hook);
        }

        if ($audit !== null) {
            $this->_lastAuditObject = $audit;
        }

        if ($save_hook && \method_exists($this, 'saveHook')) {
            $this->saveHook($before ?: [], $after ?: [], $this->_changed);
        }

        $this->purgeCache();

        $this->_lastChanged = $this->_changed;
        $this->_changed = [];

        return true;
    }

    /**
     * @return array{array<string, mixed>|false, array<string, mixed>|false, AuditInterface|null}
     */
    private function persistChanges(bool $save_hook, ?Audit $transactionalAudit = null): array
    {
        $version_field = \constant($this->myName . '::VERSION_FIELD');
        $before    = [];
        $after     = [];
        $audit     = null;

        // ============================================================================== Audit
        if ($this->_audit || $save_hook) {
            $sql = "SELECT * FROM {$this->table_name} WHERE {$this->primary_name} = :primary";
            if ($transactionalAudit !== null) {
                $sql .= ' FOR UPDATE';
            }
            $qry = $this->_db->prepare($sql);
            $qry->execute([
                ':primary' => $this->{$this->primary_name},
            ]);
            $before = $qry->fetch(PDO::FETCH_ASSOC) ?? [];
            $qry->closeCursor();
            unset($qry);
        }

        // ============================================================================== Write Logic
        if ($this->_canInsert) {
            $auto_increment = \constant($this->myName . '::AUTO_INCREMENT');
            $fields         = \array_keys(static::$dbInfo);
            if (!\in_array($this->primary_name, $fields)) {
                $fields[] = $this->primary_name;
            }
            $params = [];
            if (\count($fields) > 1) {    // 1 being the primary key
                $sql = 'INSERT INTO ' . $this->table_name .
                    ' (' . \implode(', ', $fields) .
                    ') VALUES (:' . \implode(', :', $fields) . ') ON DUPLICATE KEY UPDATE ';
                foreach ($fields as $field) {
                    $params[':' . $field] = (null == $this->{$field} ? '' : $this->{$field});
                    if ($field == $this->primary_name && $auto_increment) {
                        continue;
                    }
                    $sql .= "{$field} = VALUES({$field}), \n";
                }
                $sql = \rtrim($sql, ", \n");
                $qry = $this->_db->prepare($sql);
                $qry->execute($params);
                $newId = $this->_db->lastInsertId();
                if ($newId > 0) {
                    $this->{$this->primary_name} = $newId;
                }
                $qry->closeCursor();
                unset($qry);
            } else {
                $sql = 'INSERT IGNORE INTO ' . $this->table_name .
                    ' (' . \implode(', ', $fields) . ') VALUES (:' .
                    \implode(', :', $fields) . ')';
                foreach ($fields as $field) {
                    $params[':' . $field] = (null == $this->{$field} ? '' : $this->{$field});
                }

                $sql = \rtrim($sql, ", \n");
                $qry = $this->_db->prepare($sql);
                $qry->execute($params);
                $newId = $this->_db->lastInsertId();
                if ($newId > 0) {
                    $this->{$this->primary_name} = $newId;
                }
                $qry->closeCursor();
                unset($qry);
            }
        } else {
            $sql                       = 'UPDATE ' . $this->table_name . ' SET ';
            $params[':' . $this->primary_name] = $this->{$this->primary_name};
            foreach ($this->_changed as $key) {
                $sql             .= $key . ' = :' . $key . ', ';
                $params[':' . $key] = $this->{$key};
            }
            $sql = \substr($sql, 0, -2);   // Remove last ', ';
            if (!empty($version_field)) {
                $sql .= ', ' . $version_field . ' = ' . $version_field . ' + 1';
            }
            $sql .= ' WHERE ' . $this->primary_name . ' = :' . $this->primary_name;

            $qry = $this->_db->prepare($sql);
            $qry->execute($params);
            $qry->closeCursor();
            unset($qry);
        }

        // ============================================================================== Audit
        if ($this->_audit || $save_hook) {
            $sql   = 'SELECT * FROM ' . $this->table_name . ' WHERE ' . $this->primary_name . ' = :primary';
            $qry = $this->_db->prepare($sql);
            $qry->execute([
                ':primary' => $this->{$this->primary_name},
            ]);
            $after = $qry->fetch(PDO::FETCH_ASSOC) ?? [];
            $qry->closeCursor();
            unset($qry);

            // The is_array check solves issues with canInsert style objects
            if (\is_array($before) && \is_array($after) && !empty($this->_auditHandler)) {
                if ($transactionalAudit !== null) {
                    $transactionalAudit->storeLogInTransaction(
                        $this->_db,
                        $this->table_name,
                        $this->{$this->primary_name},
                        $before,
                        $after,
                    );
                    $audit = $transactionalAudit;
                } else {
                    /** @var AuditInterface $audit */
                    $audit = new $this->_auditHandler($this->_common);
                    $audit->storeLog($this->table_name, $this->{$this->primary_name}, $before, $after);
                }
            }
        }

        return [$before, $after, $audit];
    }

    /**
     * Purges the current item from Redis.
     *
     * @return void
     */
    public function purgeCache(): void
    {
        if ($this->_canCache && $this->_cache) {
            $this->_cache->hDel($this->myName, 'key_' . $this->{$this->primary_name});

            if ($this->_canCacheAfterPurge) {
                $this->setCacheData();
            }
        }
    }

    /**
     * Gets the field keys from the dbInfo array.
     *
     * @return list<string>
     */
    public function getFieldKeys(): array
    {
        return \array_keys(static::$dbInfo);
    }

    /**
     * @return bool
     */
    public function _hasChanged(): bool
    {
        return \count($this->_changed) > 0;
    }

    /**
     * @return list<string>
     */
    public function _getChanged(): array
    {
        return $this->_changed;
    }

    /**
     * @return list<string>
     */
    public function _getLastChanged(): array
    {
        return $this->_lastChanged;
    }

    /**
     * @param string $key
     *
     * @return mixed
     */
    protected function get(string $key): mixed
    {
        return $this->{$key};
    }

    /**
     * @param list<string> $fields
     *
     * @return array<string, mixed>
     */
    protected function getArray(array $fields): array
    {
        $return = [];
        foreach ($fields as $k) {
            $return[$k] = $this->{$k};
        }

        return $return;
    }

    /**
     * @param string $key
     * @param mixed  $val
     *
     * @return $this
     */
    protected function set(string $key, mixed $val)
    {
        if ($this->{$key} !== $val) {
            $this->{$key} = $val;
            if (!\in_array($key, $this->_changed)) {
                $this->_changed[] = $key;
            }
        }

        return $this;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    protected function setArray(array $data)
    {
        foreach ($data as $k => $v) {
            $this->set($k, $v);
        }

        return $this;
    }

    /**
     * @return void
     */
    protected function setCacheData(): void
    {
        // Caching Disabled
        if (!$this->_canCache || $this->_cacheTTL < 0) {
            return;
        }

        $fields     = \array_keys(static::$dbInfo);
        $data       = [];
        foreach ($fields as $field) {
            $data[$field] = $this->{$field};
        }
        if ($this->_cacheTTL > 0) {
            $data['ORM_TIME'] = \time() + $this->_cacheTTL;
        }

        ORMLogger::getLogger()->info('ORM: DS: SCD: ' . $this->table_name . ': Setting Cache Data', $data);

        $this->_cache->hSet($this->myName, 'key_' . $this->{$this->primary_name}, \serialize($data));
    }
}
