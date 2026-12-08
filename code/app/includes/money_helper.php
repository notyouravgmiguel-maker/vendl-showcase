<?php
// app/includes/money_helper.php — My Money: one month of tracked money, insights that say what they're based on,
// saving streaks and the health checklist. Sources are always kept apart:
//   vendl  = transactions on Vendl (VX_SPEND / VX_INCOME)
//   logged = manual_entries the user typed in
// Nothing from banks is connected, so nothing here is "all your money": it is what has been recorded.
require_once __DIR__ . '/insights_helper.php';

if (!function_exists('vx_money_range')) {

    /** Tracked money between $from and $to (exclusive), by source and category, plus daily out totals. */
    function vx_money_range(PDO $pdo, int $userId, string $from, string $to): array {
        vx_insights_ensure_tables($pdo);
        $r = ['vin' => 0.0, 'vout' => 0.0, 'lin' => 0.0, 'lout' => 0.0, 'vcount' => 0, 'lcount' => 0, 'cats' => [], 'daily' => [], 'cashback' => 0.0];
        $st = $pdo->prepare("SELECT type, DATE(created_at) d, SUM(CASE WHEN " . VX_INCOME . " THEN amount ELSE 0 END) i,
                SUM(CASE WHEN " . VX_SPEND . " THEN amount ELSE 0 END) o, SUM(CASE WHEN " . VX_SPEND . " OR " . VX_INCOME . " THEN 1 ELSE 0 END) n
            FROM transactions WHERE user_id = ? AND created_at >= ? AND created_at < ? GROUP BY type, d");
        $st->execute([$userId, $from, $to]);
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $x) {
            $r['vin'] += (float)$x['i']; $r['vout'] += (float)$x['o']; $r['vcount'] += (int)$x['n'];
            if ((float)$x['o'] > 0) {
                $k = vx_type_label($x['type']);
                $r['cats'][$k] = ($r['cats'][$k] ?? ['label' => $k, 'vendl' => 0.0, 'logged' => 0.0, 'type' => $x['type']]);
                $r['cats'][$k]['vendl'] += (float)$x['o'];
                $r['daily'][$x['d']] = ($r['daily'][$x['d']] ?? 0) + (float)$x['o'];
            }
        }
        $st = $pdo->prepare('SELECT kind, category, entry_date d, SUM(amount) s, COUNT(*) n FROM manual_entries WHERE user_id = ? AND entry_date >= ? AND entry_date < ? GROUP BY kind, category, d');
        $st->execute([$userId, $from, $to]);
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $x) {
            $r['lcount'] += (int)$x['n'];
            if ($x['kind'] === 'IN') { $r['lin'] += (float)$x['s']; continue; }
            $r['lout'] += (float)$x['s'];
            $k = $x['category'];
            $r['cats'][$k] = ($r['cats'][$k] ?? ['label' => $k, 'vendl' => 0.0, 'logged' => 0.0, 'type' => null]);
            $r['cats'][$k]['logged'] += (float)$x['s'];
            $r['daily'][$x['d']] = ($r['daily'][$x['d']] ?? 0) + (float)$x['s'];
        }
        foreach ($r['cats'] as &$c) $c['total'] = $c['vendl'] + $c['logged'];
        unset($c);
        uasort($r['cats'], function ($a, $b) { return $b['total'] <=> $a['total']; });
        $r['cats'] = array_values($r['cats']);
        require_once __DIR__ . '/badges_helper.php';
        vx_badges_ensure_tables($pdo);
        $st = $pdo->prepare("SELECT COALESCE(SUM(" . vx_cashback_sql('t') . "), 0) FROM transactions t WHERE t.user_id = ? AND " . vx_cashback_eligible_sql('t') . " AND t.created_at >= ? AND t.created_at < ?");
        $st->execute([$userId, $from, $to]);
        $r['cashback'] = (float)$st->fetchColumn();
        $r['in'] = $r['vin'] + $r['lin'];
        $r['out'] = $r['vout'] + $r['lout'];
        $r['net'] = $r['in'] - $r['out'];
        return $r;
    }

    /** "Dec 1–8" style label for [from, to). */
    function vx_money_period(string $from, string $to): string {
        $last = strtotime($to . ' -1 day');
        $f = strtotime($from);
        if (date('Y-m', $f) === date('Y-m', $last)) return date('M j', $f) . (date('j', $f) === date('j', $last) ? '' : '–' . date('j', $last));
        return date('M j', $f) . ' – ' . date('M j', $last);
    }

    /** How many entries a figure is built on, in words. */
    function vx_money_basis(array $r): string {
        $p = [];
        if ($r['vcount']) $p[] = $r['vcount'] . ' Vendl ' . ($r['vcount'] === 1 ? 'transaction' : 'transactions');
        if ($r['lcount']) $p[] = $r['lcount'] . ($r['lcount'] === 1 ? ' entry' : ' entries') . ' you logged';
        return $p ? implode(' and ', $p) : 'no recorded transactions';
    }

    /**
     * Insights, each with the data it stands on. A card only appears when its data is complete enough
     * to say it honestly (e.g. a month comparison needs both periods recorded).
     * $month is the selected YYYY-MM; $d is vx_insights(); $budgets vx_budget_status().
     */
    function vx_money_insights(PDO $pdo, int $userId, string $month, array $d): array {
        $out = [];
        $isNow = $month === date('Y-m');
        $from = $month . '-01';
        $to = $isNow ? date('Y-m-d', strtotime('+1 day')) : date('Y-m-d', strtotime($from . ' +1 month'));
        $cur = vx_money_range($pdo, $userId, $from, $to);
        $days = max(1, (int)round((strtotime($to) - strtotime($from)) / 86400));
        $period = vx_money_period($from, $to);

        // Same stretch of the month before, so a half month isn't compared with a whole one.
        $pFrom = date('Y-m-01', strtotime($from . ' -1 month'));
        $pTo = date('Y-m-d', min(strtotime($pFrom . ' +' . $days . ' days'), strtotime($from)));
        $prev = vx_money_range($pdo, $userId, $pFrom, $pTo);
        if ($cur['out'] > 0 && $prev['out'] > 0 && $days >= 5) {
            $pct = round(($cur['out'] - $prev['out']) / $prev['out'] * 100);
            if (abs($pct) >= 5) $out[] = ['icon' => $pct > 0 ? 'trending_up' : 'trending_down', 'tone' => $pct > 0 ? 'warn' : null,
                'text' => 'You spent ' . abs($pct) . '% ' . ($pct > 0 ? 'more' : 'less') . ' than the same days last month.',
                'basis' => 'Money out ' . $period . ' vs ' . vx_money_period($pFrom, $pTo) . ' · ' . vx_money_basis($cur) . ' this month'];
        }
        if ($cur['cats']) {
            $top = $cur['cats'][0];
            $out[] = ['icon' => 'pie_chart', 'text' => $top['label'] . ' is your biggest category: ₦' . number_format($top['total']) . ', ' . round($top['total'] / max(1, $cur['out']) * 100) . '% of money out.',
                'basis' => $period . ' · ' . vx_money_basis($cur)];
            $out[] = ['icon' => 'calendar_today', 'text' => 'You spend about ₦' . number_format($cur['out'] / $days) . ' a day.',
                'basis' => 'Money out over ' . $days . ' ' . ($days === 1 ? 'day' : 'days') . ', ' . $period];
        }
        $due = array_filter($d['upcoming'], function ($p) { return $p['days'] <= 7; });
        if ($due) $out[] = ['icon' => 'event', 'tone' => 'warn', 'text' => count($due) . ' ' . (count($due) === 1 ? 'payment is' : 'payments are') . ' due in the next 7 days, ₦' . number_format(array_sum(array_column($due, 'amount'))) . ' in all.',
            'basis' => 'Your payment reminders'];
        foreach ($d['budgets'] as $b) {
            if ($b['pct'] >= .75) {
                $out[] = ['icon' => $b['pct'] >= 1 ? 'error' : 'warning', 'tone' => $b['pct'] >= 1 ? 'alert' : 'warn',
                    'text' => $b['pct'] >= 1 ? "{$b['label']} is ₦" . number_format(-$b['left']) . ' over budget.' : "{$b['label']} budget is " . round($b['pct'] * 100) . '% used, ₦' . number_format($b['left']) . ' left.',
                    'basis' => 'Budget ₦' . number_format($b['limit']) . ' for ' . date('F') . ($b['used_logged'] > 0 ? ' · includes ₦' . number_format($b['used_logged']) . ' you logged' : '')];
                break;
            }
        }
        $goals = array_filter($d['goals'], function ($g) { return $g['eta'] !== 'done'; });
        if ($goals) {
            $s = array_sum(array_column($goals, 'saved')); $t = array_sum(array_column($goals, 'target'));
            $out[] = ['icon' => 'savings', 'text' => 'Your goals are ' . round($s / max(1, $t) * 100) . '% of the way: ₦' . number_format($s) . ' of ₦' . number_format($t) . '.',
                'basis' => count($goals) . ' active ' . (count($goals) === 1 ? 'goal' : 'goals') . ', amounts you added'];
        }
        // Best month: only complete past months, and only with 3+ that recorded money both in and out.
        $full = [];
        foreach ($d['flow6'] as $k => $b) if ($k < date('Y-m') && $b['in'] > 0 && $b['out'] > 0) $full[$k] = $b['in'] - $b['out'];
        if (count($full) >= 3) {
            arsort($full);
            $best = array_key_first($full);
            if ($full[$best] > 0) $out[] = ['icon' => 'emoji_events', 'text' => date('F', strtotime($best . '-01')) . ' was your best month: ₦' . number_format($full[$best]) . ' more in than out.',
                'basis' => 'Tracked money in minus out, ' . count($full) . ' complete months'];
        }
        return ['cards' => $out, 'cur' => $cur, 'prev' => $prev, 'days' => $days, 'period' => $period];
    }

    /** Weeks in a row (ending this week or last) with money added to a goal. */
    function vx_goal_streak(PDO $pdo, int $userId): int {
        $st = $pdo->prepare("SELECT DISTINCT YEARWEEK(created_at, 3) FROM goal_contributions WHERE user_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 60 WEEK)");
        $st->execute([$userId]);
        $weeks = array_flip(array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN)));
        $yw = function (int $t) { return (int)(date('o', $t) . date('W', $t)); };
        $t = time();
        if (!isset($weeks[$yw($t)])) $t -= 7 * 86400; // this week isn't over yet
        $n = 0;
        while (isset($weeks[$yw($t)])) { $n++; $t -= 7 * 86400; }
        return $n;
    }

    /** Categories for the log form: the defaults plus what this user typed before, most used first. */
    function vx_entry_categories(PDO $pdo, int $userId): array {
        $st = $pdo->prepare('SELECT kind, category FROM manual_entries WHERE user_id = ? GROUP BY kind, category ORDER BY COUNT(*) DESC LIMIT 40');
        $st->execute([$userId]);
        $out = ['IN' => [], 'OUT' => []];
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) if (isset($out[$r['kind']])) $out[$r['kind']][] = $r['category'];
        foreach (VX_MANUAL_CATEGORIES as $k => $list) $out[$k] = array_values(array_unique(array_merge($out[$k], $list)));
        return $out;
    }

    /** A short checklist computed from the user's own set-up. Each item: [done, text, tab]. */
    function vx_money_checklist(array $d, bool $remindersOn, int $loggedThisMonth): array {
        $hasEmergency = (bool)array_filter($d['goals'], function ($g) { return stripos($g['name'], 'emergency') !== false; });
        $within = !array_filter($d['budgets'], function ($b) { return $b['pct'] >= 1; });
        return [
            [(bool)$d['budgets'], 'Set at least one monthly budget', 'budgets'],
            [(bool)$d['budgets'] && $within, 'Every budget is inside its limit this month', 'budgets'],
            [(bool)$d['goals'], 'Have a savings goal', 'goals'],
            [$hasEmergency, 'Start an emergency fund goal', 'goals'],
            [(bool)$d['upcoming'], 'Add your regular bills so nothing catches you out', 'payments'],
            [$remindersOn, 'Keep reminders and budget alerts on', 'payments'],
            [$loggedThisMonth > 0, 'Log cash and bank spending this month', 'overview'],
        ];
    }
}

// Self-check: php app/includes/money_helper.php
if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    assert(vx_goal_plan_amount(7000, date('Y-m-d', strtotime('+7 days')), 'daily') == 1000);
    assert(vx_goal_plan_amount(7000, date('Y-m-d', strtotime('+14 days')), 'weekly') == 3500);
    assert(vx_goal_plan_amount(0, '2030-01-01', 'weekly') === null);
    assert(vx_goal_plan_amount(500, null, 'weekly') === null);
    assert(vx_budget_def('G:FOOD')[0] === 'Food & groceries');
    assert(vx_budget_def('DATA')[1] === ['DATA']);
    assert(vx_budget_def('C:Gym')[2] === ['Gym']);
    assert(vx_budget_def('C:') === null && vx_budget_def('NOPE') === null);
    assert(vx_money_period('2026-12-01', '2026-12-09') === 'Dec 1–8');
    assert(vx_money_period('2026-11-01', '2026-12-01') === 'Nov 1–30');
    echo "money_helper ok\n";
}
