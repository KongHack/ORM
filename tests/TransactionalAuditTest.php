<?php

namespace GCWorld\ORM\Tests;

use GCWorld\Interfaces\CommonInterface;
use GCWorld\Interfaces\Database\DatabaseInterface;
use GCWorld\ORM\Audit;
use GCWorld\ORM\ORMException;
use PHPUnit\Framework\TestCase;

final class TransactionalAuditTest extends TestCase
{
    public function testRejectsADifferentAuditConnection(): void
    {
        $model = $this->createStub(DatabaseInterface::class);
        $audit = $this->createMock(DatabaseInterface::class);
        $audit->method('inTransaction')->willReturn(true);
        $audit->expects(self::never())->method('prepare');

        $this->expectException(ORMException::class);
        $this->expectExceptionMessage('Transactional auditing requires the active model connection');
        $this->handler($audit)->storeLogInTransaction($model, 'Posts', 1, ['body' => 'a'], ['body' => 'b'], 1);
    }

    public function testRejectsAConnectionWithoutAnActiveTransaction(): void
    {
        $db = $this->createMock(DatabaseInterface::class);
        $db->method('inTransaction')->willReturn(false);
        $db->expects(self::never())->method('prepare');

        $this->expectException(ORMException::class);
        $this->expectExceptionMessage('Transactional auditing requires the active model connection');
        $this->handler($db)->storeLogInTransaction($db, 'Posts', 1, ['body' => 'a'], ['body' => 'b'], 1);
    }

    private function handler(DatabaseInterface $db): Audit
    {
        $common = $this->createStub(CommonInterface::class);
        $common->method('getDatabase')->willReturn($db);

        return new class ($common) extends Audit {
            public function __construct(CommonInterface $common)
            {
                $this->cCommon = $common;
            }
        };
    }
}
