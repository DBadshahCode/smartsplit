<?php

declare(strict_types=1);

use App\Libraries\ExpenseCalculatorService;
use PHPUnit\Framework\TestCase;

final class ExpenseCalculatorServiceTest extends TestCase
{
    public function testSplitEqualDistributesEvenly(): void
    {
        $service = (new ReflectionClass(ExpenseCalculatorService::class))
            ->newInstanceWithoutConstructor();

        $method = (new ReflectionClass(ExpenseCalculatorService::class))
            ->getMethod('splitEqual');
        $method->setAccessible(true);

        $dist = [];
        $expense = ['amount' => 300.0];
        $userIds = [1, 2, 3];

        $method->invokeArgs($service, [&$dist, $expense, $userIds]);

        $this->assertSame(100.0, $dist[1]['expenses_amount']);
        $this->assertSame(100.0, $dist[2]['expenses_amount']);
        $this->assertSame(100.0, $dist[3]['expenses_amount']);
    }

    public function testSplitByDaysPresentDistributesProportionally(): void
    {
        $service = (new ReflectionClass(ExpenseCalculatorService::class))
            ->newInstanceWithoutConstructor();

        $method = (new ReflectionClass(ExpenseCalculatorService::class))
            ->getMethod('splitByDaysPresent');
        $method->setAccessible(true);

        $dist = [];
        $expense = [
            'id'        => 10,
            'amount'    => 300.0,
            'from_date' => '2026-02-01',
            'to_date'   => '2026-02-10', // 10 days inclusive
        ];
        $userIds = [1, 2];
        // User 1: 10 present days, User 2: 5 present days (5 absent) => 2:1 ratio
        $absentMap = [2 => 5];

        $method->invokeArgs($service, [&$dist, $expense, $userIds, $absentMap]);

        $this->assertEqualsWithDelta(200.0, $dist[1]['expenses_amount'], 0.001);
        $this->assertEqualsWithDelta(100.0, $dist[2]['expenses_amount'], 0.001);
    }
}
