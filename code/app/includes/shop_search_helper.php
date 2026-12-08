<?php
// app/includes/shop_search_helper.php — Shop discovery and natural search.
//   vx_shop_hidden_store / vx_shop_placeholder: keep test stores and placeholder items (P24, "test") out of discovery.
//     They still open by direct link, so nothing breaks for their owners.
//   vx_shop_parse: "iPhone 13 under ₦300,000", "used generators", "grocery stores near me", "laptop repair in Ikeja"
//     → terms + max/min price + place + near + used + verified + services.
//   vx_shop_search: products (or services) matching a parsed query, paged.
// Self-test: php app/includes/shop_search_helper.php

if (!function_exists('vx_shop_parse')) {

    function vx_shop_hidden_store(string $name): bool {
        return (bool)preg_match('/\b(test|demo|dummy|sample)\b|^zz\b/i', trim($name));
    }

    function vx_shop_placeholder(string $title): bool {
        $t = trim($title);
        return $t === '' || (bool)preg_match('/^[a-z]{0,2}\s?-?\d{1,4}$/i', $t) || (bool)preg_match('/\b(test|placeholder|dummy|lorem|asdf)\b/i', $t);
    }

    /** Drop hidden stores and repeat names (first one wins). Works on any rows with store_name. */
    function vx_shop_clean_stores(array $rows): array {
        $seen = [];
        $out = [];
        foreach ($rows as $r) {
            $k = mb_strtolower(trim((string)($r['store_name'] ?? '')));
            if (vx_shop_hidden_store($k) || isset($seen[$k])) continue;
            $seen[$k] = true;
            $out[] = $r;
        }
        return $out;
    }

    function vx_shop_amount(string $n, string $unit = ''): int {
        $v = (float)str_replace(',', '', $n);
        $u = strtolower($unit);
        if ($u === 'k') $v *= 1000;
        if ($u === 'm' || $u === 'million') $v *= 1000000;
        return (int)round($v);
    }

    /** $places: known place names (areas, cities, states) in any case. */
    function vx_shop_parse(string $q, array $places = []): array {
        $p = ['q' => trim($q), 'terms' => [], 'max' => null, 'min' => null, 'place' => null, 'near' => false,
              'used' => false, 'verified' => false, 'services' => false, 'cheap' => false, 'deals' => false];
        $s = ' ' . mb_strtolower(trim($q)) . ' ';
        $num = '(?:₦|n|ngn)?\s*([\d][\d,]*(?:\.\d+)?)\s*(k|m|million)?\b';
        if (preg_match("/\bbetween\s+$num\s+(?:and|-|to)\s+$num/u", $s, $m)) { $p['min'] = vx_shop_amount($m[1], $m[2] ?? ''); $p['max'] = vx_shop_amount($m[3], $m[4] ?? ''); $s = str_replace($m[0], ' ', $s); }
        if (preg_match("/\b(?:under|below|less than|max|maximum|cheaper than|within)\s+$num/u", $s, $m)) { $p['max'] = vx_shop_amount($m[1], $m[2] ?? ''); $s = str_replace($m[0], ' ', $s); }
        if (preg_match("/\b(?:over|above|more than|from|min|minimum|at least)\s+$num/u", $s, $m)) { $p['min'] = vx_shop_amount($m[1], $m[2] ?? ''); $s = str_replace($m[0], ' ', $s); }
        if (preg_match('/\b(near me|nearby|around me|close to me|near)\b/u', $s, $m)) { $p['near'] = true; $s = str_replace($m[0], ' ', $s); }
        // "in Ikeja", "at Alagbaka", or a known place anywhere in the text
        usort($places, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        foreach ($places as $pl) {
            $pl = mb_strtolower(trim((string)$pl));
            if ($pl !== '' && preg_match('/\b(?:in|at|around)?\s*' . preg_quote($pl, '/') . '\b/u', $s, $m)) { $p['place'] = $pl; $s = str_replace($m[0], ' ', $s); break; }
        }
        if (preg_match('/\b(used|second[- ]?hand|fairly used|tokunbo|refurbished|pre-?owned)\b/u', $s, $m)) { $p['used'] = true; $s = str_replace($m[0], ' ', $s); }
        if (preg_match('/\bverified\b/u', $s, $m)) { $p['verified'] = true; $s = str_replace($m[0], ' ', $s); }
        if (preg_match('/\b(deals?|on sale|sales?|discounts?|discounted|promos?|offers?)\b/u', $s, $m)) { $p['deals'] = true; $s = str_replace($m[0], ' ', $s); }
        if (preg_match('/\b(affordable|cheap|cheapest|budget|low cost)\b/u', $s, $m)) { $p['cheap'] = true; $s = str_replace($m[0], ' ', $s); }
        if (preg_match('/\b(services?|repairs?|fix|fixing|plumbers?|electricians?|cleaners?|cleaning|photographers?|designers?|mechanics?|tutors?|tutoring|lessons?|makeup artists?|barbers?|tailors?)\b/u', $s, $m)) {
            $p['services'] = true;
            if (preg_match('/^services?$/', $m[1])) $s = str_replace($m[0], ' ', $s);
        }
        $stop = ['in', 'at', 'for', 'the', 'a', 'an', 'and', 'or', 'with', 'of', 'me', 'my', 'to', 'some', 'any', 'buy', 'find', 'shop', 'shops', 'store', 'stores', 'seller', 'sellers', 'vendor', 'vendors', 'price', 'prices', 'naira', 'new', 'brand', "women's", "men's"];
        foreach (preg_split('/[^\p{L}\p{N}\']+/u', $s, -1, PREG_SPLIT_NO_EMPTY) as $w) {
            if (in_array($w, $stop, true) || mb_strlen($w) < 2) continue;
            if (mb_strlen($w) > 4 && preg_match('/ies$/u', $w)) $w = mb_substr($w, 0, -3) . 'y';       // "groceries" → "grocery"
            elseif (mb_strlen($w) > 3 && preg_match('/[^s]s$/u', $w)) $w = mb_substr($w, 0, -1);        // "generators" → "generator"
            $p['terms'][] = $w;
        }
        $p['terms'] = array_values(array_unique($p['terms']));
        return $p;
    }

    /** Words that stand for whole categories ("grocery" finds Groceries, food, provisions). */
    function vx_shop_synonyms(string $t): array {
        $map = [
            'grocery' => ['grocer', 'provision', 'food', 'supermarket'], 'groceries' => ['grocer', 'provision', 'food'], 'food' => ['food', 'provision', 'grocer', 'restaurant'],
            'phone' => ['phone', 'iphone', 'samsung', 'tecno', 'infinix', 'gadget'], 'gadget' => ['gadget', 'phone', 'electronic'], 'laptop' => ['laptop', 'macbook', 'computer', 'notebook'],
            'furniture' => ['furniture', 'sofa', 'chair', 'table', 'bed', 'wardrobe', 'home'], 'clothing' => ['cloth', 'fashion', 'wear', 'dress', 'shirt', 'apparel'], 'clothe' => ['cloth', 'fashion', 'wear', 'dress', 'apparel'],
            'fashion' => ['fashion', 'cloth', 'wear', 'apparel'], 'beauty' => ['beauty', 'cosmetic', 'skin', 'hair'], 'electronic' => ['electronic', 'gadget', 'phone', 'tv'],
        ];
        return $map[$t] ?? [$t];
    }

    /**
     * Products for a parsed query. $nearFn(array store): bool decides "near". Returns ['items' => rows, 'total' => n].
     * Each term must match title, description, category or store name (any synonym).
     */
    function vx_shop_search(PDO $pdo, array $p, int $page = 1, int $per = 24, ?callable $nearFn = null): array {
        $where = ["p.status = 'ACTIVE'", "s.status IN ('APPROVED','ACTIVE')"];
        $args = [];
        $where[] = $p['services'] ? "p.listing_type IN ('SERVICE','BOOKING')" : "COALESCE(p.listing_type,'PHYSICAL') = 'PHYSICAL'";
        foreach ($p['terms'] as $t) {
            if ($p['services'] && preg_match('/^(repair|fix|fixing|service|cleaning|tutoring|lesson)$/', $t)) continue; // the service word itself isn't in titles
            $or = [];
            foreach (vx_shop_synonyms($t) as $syn) { $or[] = "(p.title LIKE ? OR p.description LIKE ? OR p.category LIKE ? OR s.store_name LIKE ? OR s.category LIKE ?)"; array_push($args, "%$syn%", "%$syn%", "%$syn%", "%$syn%", "%$syn%"); }
            $where[] = '(' . implode(' OR ', $or) . ')';
        }
        $price = "CASE WHEN p.flash_price IS NOT NULL AND p.flash_ends_at > NOW() THEN p.flash_price ELSE p.price END";
        if ($p['max'] !== null) { $where[] = "$price <= ?"; $args[] = $p['max']; }
        if ($p['min'] !== null) { $where[] = "$price >= ?"; $args[] = $p['min']; }
        if ($p['used']) $where[] = "(p.title REGEXP 'used|second|tokunbo|refurb|pre-?owned' OR p.description REGEXP 'used|second|tokunbo|refurb|pre-?owned')";
        if ($p['deals']) $where[] = "p.flash_price IS NOT NULL AND p.flash_ends_at > NOW()";
        if ($p['verified']) $where[] = "(s.document_url IS NOT NULL AND s.document_url <> '')";
        if ($p['place']) { $where[] = "(LOWER(s.area) LIKE ? OR LOWER(s.state) LIKE ? OR LOWER(s.address) LIKE ?)"; array_push($args, "%{$p['place']}%", "%{$p['place']}%", "%{$p['place']}%"); }
        $order = $p['cheap'] ? "$price ASC" : "(p.stock_quantity > 0) DESC, (p.image_url IS NOT NULL AND p.image_url <> '') DESC, p.id DESC";
        $st = $pdo->prepare("SELECT p.*, s.store_name, s.slug, s.area, s.state, s.address, s.document_url FROM products p JOIN stores s ON s.id = p.store_id WHERE " . implode(' AND ', $where) . " ORDER BY $order LIMIT 400");
        $st->execute($args);
        $rows = array_values(array_filter($st->fetchAll(PDO::FETCH_ASSOC), fn($r) => !vx_shop_hidden_store($r['store_name']) && !vx_shop_placeholder($r['title'])));
        if ($p['near'] && $nearFn) {
            // Near first, then everything else (still useful when little is close by).
            usort($rows, fn($a, $b) => (int)$nearFn($b) <=> (int)$nearFn($a));
        }
        return ['items' => array_slice($rows, ($page - 1) * $per, $per), 'total' => count($rows)];
    }
}

// ---------------------------------------------------------------- self-test (CLI only)
if (PHP_SAPI === 'cli' && realpath($_SERVER['argv'][0] ?? '') === realpath(__FILE__)) {
    $places = ['Akure', 'Ikeja', 'Alagbaka', 'Lagos', 'Ondo'];
    $a = vx_shop_parse('iPhone 13 under ₦300,000', $places);
    assert($a['max'] === 300000 && $a['terms'] === ['iphone', '13'], json_encode($a));
    $a = vx_shop_parse('Affordable furniture in Akure', $places);
    assert($a['cheap'] && $a['place'] === 'akure' && $a['terms'] === ['furniture'], json_encode($a));
    $a = vx_shop_parse('Grocery stores near me', $places);
    assert($a['near'] && $a['terms'] === ['grocery'], json_encode($a));
    $a = vx_shop_parse("Women's clothing in Ikeja", $places);
    assert($a['place'] === 'ikeja' && $a['terms'] === ['clothing'], json_encode($a));
    $a = vx_shop_parse('Laptop repair services', $places);
    assert($a['services'] && in_array('laptop', $a['terms'], true), json_encode($a));
    $a = vx_shop_parse('Used generators', $places);
    assert($a['used'] && $a['terms'] === ['generator'], json_encode($a));
    $a = vx_shop_parse('Verified electronics sellers', $places);
    assert($a['verified'] && $a['terms'] === ['electronic'], json_encode($a));
    $a = vx_shop_parse('phones between 50k and 120k', $places);
    assert($a['min'] === 50000 && $a['max'] === 120000 && $a['terms'] === ['phone'], json_encode($a));
    assert(vx_shop_placeholder('P24') && vx_shop_placeholder('test item') && !vx_shop_placeholder('iPhone 13'));
    assert(vx_shop_hidden_store('ZZ Test Store') && !vx_shop_hidden_store("Ade's Phones"));
    assert(count(vx_shop_clean_stores([['store_name' => 'A'], ['store_name' => 'a '], ['store_name' => 'ZZ Test Store'], ['store_name' => 'B']])) === 2);
    $a = vx_shop_parse('Groceries on sale', $places);
    assert($a['deals'] && $a['terms'] === ['grocery'], json_encode($a));
    echo "shop_search_helper: all checks passed\n";
}
