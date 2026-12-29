<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use DateTimeImmutable;
use RuntimeException;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // Get available user IDs as integers
        $userIds = array_map(
            'intval',
            array_column(
                $this->db->table('users')
                    ->select('id')
                    ->get()
                    ->getResultArray(),
                'id'
            )
        );

        if ($userIds === []) {
            throw new RuntimeException('No users found. Please run UserSeeder first.');
        }

        // Get active expense types (including split_method for realistic date ranges)
        $expenseTypes = $this->db->table('expense_types')
            ->select('id, split_method')
            ->where('is_active', 1)
            ->get()
            ->getResultArray();

        if ($expenseTypes === []) {
            throw new RuntimeException('No active expense types found. Please run ExpenseTypeSeeder first.');
        }

        $userCount = count($userIds);
        $baseMonth = new DateTimeImmutable('first day of this month');

        $expenseTable = $this->db->table('expenses');
        $expenseInvolvements = [];

        $this->db->transStart();

        for ($i = 1; $i <= 20; $i++) {
            // Spread across the current month and the previous 3 months (5 per month).
            // Anchoring on the 1st avoids PHP's strtotime('-N months') overflow bug.
            $monthOffset = (int) floor(($i - 1) / 5);
            $monthDate   = $baseMonth->modify("-{$monthOffset} months");
            $billingMonth = $monthDate->format('Y-m');
            $daysInMonth  = (int) $monthDate->format('t');

            $type = $expenseTypes[array_rand($expenseTypes)];
            $splitMethod = (string) ($type['split_method'] ?? 'equal');

            if ($splitMethod === 'daysPresent') {
                // Full-month range makes days-present / absent-day testing realistic.
                $fromDate = $monthDate->format('Y-m-01');
                $toDate   = $monthDate->format('Y-m-' . sprintf('%02d', $daysInMonth));
            } else {
                $startDay = random_int(1, $daysInMonth);
                $endDay   = min($daysInMonth, $startDay + random_int(0, 2));
                $fromDate = $monthDate->format('Y-m-' . sprintf('%02d', $startDay));
                $toDate   = $monthDate->format('Y-m-' . sprintf('%02d', $endDay));
            }

            // Pick involved users first so paid_by is always a participating member.
            $minUsers     = min(3, $userCount);
            $numUsers     = random_int($minUsers, $userCount);
            $selectedKeys = array_rand($userIds, $numUsers);

            if (! is_array($selectedKeys)) {
                $selectedKeys = [$selectedKeys];
            }

            $involvedIds = array_map(
                static fn($key): int => $userIds[$key],
                $selectedKeys
            );

            $paidBy = $involvedIds[array_rand($involvedIds)];

            $expenseTable->insert([
                'expense_type_id' => (int) $type['id'],
                'amount'          => random_int(100, 1000),
                'description'     => "Expense description {$i}",
                'billing_month'   => $billingMonth,
                'from_date'       => $fromDate,
                'to_date'         => $toDate,
                'paid_by'         => $paidBy,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);

            $expenseId = (int) $this->db->insertID();

            if ($expenseId <= 0) {
                throw new RuntimeException("Failed to insert seeded expense #{$i}.");
            }

            foreach ($involvedIds as $uid) {
                $expenseInvolvements[] = [
                    'expense_id' => $expenseId,
                    'user_id'    => $uid,
                    'created_at' => $now,
                ];
            }
        }

        if ($expenseInvolvements !== []) {
            $this->db->table('expense_involvements')->insertBatch($expenseInvolvements);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            throw new RuntimeException('Expense seeding failed.');
        }
    }
}
