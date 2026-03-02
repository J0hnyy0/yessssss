<?php
$costumes = [
    ['number' => '0003', 'description' => 'Lady MacBeth F, SM', 'suit' => '01', 'color' => 'Blue', 'cost' => 15.00, 'checked_out' => '10/15', 'due_date' => '11/30', 'ytd_days' => 150, 'type' => 'Standard', 'requests_down' => 2],
    ['number' => '1342', 'description' => 'Bear F, MED', 'suit' => '01', 'color' => 'Dk. Brown', 'cost' => 12.50, 'checked_out' => '10/24', 'due_date' => '11/09', 'ytd_days' => 26, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '1344', 'description' => 'Bear F, MED', 'suit' => '02', 'color' => 'Dk. Brown', 'cost' => 12.50, 'checked_out' => '10/24', 'due_date' => '11/09', 'ytd_days' => 115, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '1347', 'description' => 'Bear F, LG', 'suit' => '01', 'color' => 'Black', 'cost' => 12.50, 'checked_out' => '10/24', 'due_date' => '11/09', 'ytd_days' => 22, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '1348', 'description' => 'Bear F, LG', 'suit' => '02', 'color' => 'Black', 'cost' => 12.50, 'checked_out' => '11/01', 'due_date' => '11/08', 'ytd_days' => 10, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '1400', 'description' => 'Goldilocks F, MED', 'suit' => '01', 'color' => 'Light Blue', 'cost' => 7.00, 'checked_out' => '10/24', 'due_date' => '11/09', 'ytd_days' => 140, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '1402', 'description' => 'Goldilocks F, MED', 'suit' => '02', 'color' => 'Light Blue', 'cost' => 7.00, 'checked_out' => '10/28', 'due_date' => '11/09', 'ytd_days' => 10, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '1852', 'description' => 'Hamlet M, MED', 'suit' => '01', 'color' => 'Dark Green', 'cost' => 15.00, 'checked_out' => '11/02', 'due_date' => '11/23', 'ytd_days' => 115, 'type' => 'Standard', 'requests_down' => 3],
    ['number' => '1853', 'description' => 'Ophelia F, SM', 'suit' => '01', 'color' => 'Light Blue', 'cost' => 15.00, 'checked_out' => '11/02', 'due_date' => '11/23', 'ytd_days' => 22, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '4715', 'description' => 'Prince M, LG', 'suit' => '01', 'color' => 'White/purple', 'cost' => 10.00, 'checked_out' => '11/04', 'due_date' => '11/21', 'ytd_days' => 145, 'type' => 'Standard', 'requests_down' => 5],
    ['number' => '4730', 'description' => 'Frog M, SM', 'suit' => '01', 'color' => 'Green', 'cost' => 7.00, 'checked_out' => '11/04', 'due_date' => '11/21', 'ytd_days' => 175, 'type' => 'Standard', 'requests_down' => 2],
    ['number' => '7822', 'description' => 'Jester M, MED', 'suit' => '01', 'color' => 'Multi', 'cost' => 7.50, 'checked_out' => '11/10', 'due_date' => '12/08', 'ytd_days' => 12, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '7824', 'description' => 'Jester M, MED', 'suit' => '02', 'color' => 'Multi', 'cost' => 7.50, 'checked_out' => '11/09', 'due_date' => '11/15', 'ytd_days' => 10, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '7823', 'description' => 'Executioner M, LG', 'suit' => '01', 'color' => 'Black', 'cost' => 7.00, 'checked_out' => '11/19', 'due_date' => '12/05', 'ytd_days' => 21, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '8645', 'description' => 'Mr. Spock N, LG', 'suit' => '01', 'color' => 'Orange', 'cost' => 18.00, 'checked_out' => '09/07', 'due_date' => '09/12', 'ytd_days' => 150, 'type' => 'Trendy', 'requests_down' => 4],
    ['number' => '9000', 'description' => 'Pantomime F, LG', 'suit' => '01', 'color' => 'Red', 'cost' => 7.00, 'checked_out' => '08/25', 'due_date' => '09/15', 'ytd_days' => 56, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '9001', 'description' => 'Pantomime M, MED', 'suit' => '01', 'color' => 'Blue', 'cost' => 7.00, 'checked_out' => '08/25', 'due_date' => '09/15', 'ytd_days' => 72, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '9121', 'description' => 'Juggler M, MED', 'suit' => '01', 'color' => 'Multi', 'cost' => 7.00, 'checked_out' => '11/05', 'due_date' => '11/19', 'ytd_days' => 14, 'type' => 'Standard', 'requests_down' => 0],
    ['number' => '9156', 'description' => 'Napoleon M, SM', 'suit' => '01', 'color' => 'Blue/white', 'cost' => 15.00, 'checked_out' => '10/26', 'due_date' => '11/23', 'ytd_days' => 56, 'type' => 'Standard', 'requests_down' => 1],
];

// Search/filter logic
$search = $_GET['search'] ?? '';
$filter_type = $_GET['type'] ?? '';
$sort = $_GET['sort'] ?? 'number';
$dir = $_GET['dir'] ?? 'asc';

$filtered = array_filter($costumes, function($c) use ($search, $filter_type) {
    $matchSearch = !$search || stripos($c['description'], $search) !== false || stripos($c['number'], $search) !== false || stripos($c['color'], $search) !== false;
    $matchType = !$filter_type || $c['type'] === $filter_type;
    return $matchSearch && $matchType;
});

usort($filtered, function($a, $b) use ($sort, $dir) {
    $val = strcmp((string)$a[$sort], (string)$b[$sort]);
    return $dir === 'asc' ? $val : -$val;
});

function sortLink($col, $label, $sort, $dir) {
    $newDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
    $arrow = $sort === $col ? ($dir === 'asc' ? ' ▲' : ' ▼') : '';
    $params = array_merge($_GET, ['sort' => $col, 'dir' => $newDir]);
    return '<a href="?' . http_build_query($params) . '">' . $label . $arrow . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merman's Costume Rental</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0e0b07;
            --surface: #1a1510;
            --surface2: #221d17;
            --gold: #c9a84c;
            --gold-light: #e8c96a;
            --red: #b83232;
            --text: #f0e8d8;
            --text-muted: #8a7d6a;
            --border: #332b20;
            --trendy: #7b4fb8;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Mono', monospace;
            min-height: 100vh;
            background-image: 
                radial-gradient(ellipse at 20% 10%, rgba(201,168,76,0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 90%, rgba(184,50,50,0.05) 0%, transparent 50%);
        }

        header {
            border-bottom: 1px solid var(--border);
            padding: 2.5rem 3rem 2rem;
            position: relative;
            overflow: hidden;
        }

        header::before {
            content: '🎭';
            position: absolute;
            right: 3rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 6rem;
            opacity: 0.06;
        }

        .header-tag {
            font-size: 0.65rem;
            letter-spacing: 0.3em;
            color: var(--gold);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 3rem);
            font-weight: 900;
            color: var(--text);
            line-height: 1;
        }

        h1 span {
            color: var(--gold);
        }

        .subtitle {
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-top: 0.4rem;
            letter-spacing: 0.1em;
        }

        .controls {
            display: flex;
            gap: 1rem;
            padding: 1.5rem 3rem;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            align-items: center;
        }

        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 200px;
        }

        .search-wrap::before {
            content: '⌕';
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        input[type="text"], select {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            font-family: 'DM Mono', monospace;
            font-size: 0.75rem;
            padding: 0.6rem 1rem 0.6rem 2.2rem;
            border-radius: 3px;
            width: 100%;
            transition: border-color 0.2s;
            outline: none;
        }

        select { padding-left: 1rem; }

        input[type="text"]:focus, select:focus {
            border-color: var(--gold);
        }

        .stats {
            display: flex;
            gap: 2rem;
            padding: 1rem 3rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.65rem;
            color: var(--text-muted);
            letter-spacing: 0.08em;
        }

        .stat strong {
            display: block;
            font-size: 1.1rem;
            color: var(--gold);
            font-family: 'Playfair Display', serif;
        }

        .table-wrap {
            padding: 1.5rem 3rem 3rem;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.72rem;
        }

        thead tr {
            border-bottom: 2px solid var(--gold);
        }

        th {
            padding: 0.7rem 0.8rem;
            text-align: left;
            font-weight: 500;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            font-size: 0.62rem;
            text-transform: uppercase;
            white-space: nowrap;
        }

        th a {
            color: inherit;
            text-decoration: none;
            transition: color 0.2s;
        }

        th a:hover { color: var(--gold-light); }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }

        tbody tr:hover {
            background: var(--surface);
        }

        td {
            padding: 0.65rem 0.8rem;
            white-space: nowrap;
        }

        .td-num {
            font-weight: 500;
            color: var(--gold);
            letter-spacing: 0.05em;
        }

        .td-desc {
            color: var(--text);
            white-space: normal;
            min-width: 130px;
        }

        .td-cost {
            color: #6db86d;
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 0.15rem 0.5rem;
            border-radius: 2px;
            font-size: 0.6rem;
            letter-spacing: 0.1em;
            font-weight: 500;
        }

        .badge-standard {
            background: rgba(201,168,76,0.12);
            color: var(--gold);
            border: 1px solid rgba(201,168,76,0.25);
        }

        .badge-trendy {
            background: rgba(123,79,184,0.15);
            color: #b387e8;
            border: 1px solid rgba(123,79,184,0.35);
        }

        .color-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
            vertical-align: middle;
            border: 1px solid rgba(255,255,255,0.15);
        }

        .requests-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
            border-radius: 11px;
            font-size: 0.7rem;
            font-weight: 500;
        }

        .req-0 { color: var(--text-muted); }
        .req-pos { background: rgba(184,50,50,0.2); color: #e07070; border: 1px solid rgba(184,50,50,0.3); padding: 0 6px; }

        .ytd-bar {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ytd-track {
            width: 50px;
            height: 3px;
            background: var(--border);
            border-radius: 2px;
            overflow: hidden;
        }

        .ytd-fill {
            height: 100%;
            border-radius: 2px;
            background: var(--gold);
        }

        .no-results {
            text-align: center;
            padding: 4rem;
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .no-results .icon { font-size: 2rem; display: block; margin-bottom: 0.5rem; }

        @media (max-width: 600px) {
            header, .controls, .stats, .table-wrap { padding-left: 1rem; padding-right: 1rem; }
        }

        <?php
        $colorMap = [
            'Blue' => '#4a7fc1', 'Dk. Brown' => '#6b4226', 'Black' => '#555',
            'Light Blue' => '#7ab3d9', 'Dark Green' => '#2d6b3c', 'White/purple' => '#9b7fc1',
            'Green' => '#4a9b5c', 'Multi' => 'linear-gradient(135deg,#c94c4c,#c9a84c,#4a9b5c)',
            'Orange' => '#d47a2a', 'Red' => '#c94c4c', 'Blue/white' => '#6a9fd4',
        ];
        ?>
    </style>
</head>
<body>

<header>
    <div class="header-tag">Database Record — Figure 14.C1</div>
    <h1>Merman's <span>Costume</span> Rental</h1>
    <div class="subtitle">Inventory Management System &nbsp;·&nbsp; <?= count($costumes) ?> records total</div>
</header>

<form method="GET">
<div class="controls">
    <div class="search-wrap">
        <input type="text" name="search" placeholder="Search by name, number, or color..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <select name="type" onchange="this.form.submit()">
        <option value="">All Types</option>
        <option value="Standard" <?= $filter_type === 'Standard' ? 'selected' : '' ?>>Standard</option>
        <option value="Trendy" <?= $filter_type === 'Trendy' ? 'selected' : '' ?>>Trendy</option>
    </select>
    <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
    <input type="hidden" name="dir" value="<?= htmlspecialchars($dir) ?>">
    <button type="submit" style="background:var(--gold);color:var(--bg);border:none;padding:0.6rem 1.2rem;font-family:'DM Mono',monospace;font-size:0.72rem;cursor:pointer;border-radius:3px;font-weight:500;letter-spacing:0.05em;">Search</button>
    <?php if ($search || $filter_type): ?>
        <a href="?" style="color:var(--text-muted);font-size:0.7rem;text-decoration:none;">✕ Clear</a>
    <?php endif; ?>
</div>
</form>

<?php
$total_cost = array_sum(array_column($filtered, 'cost'));
$avg_ytd = count($filtered) ? round(array_sum(array_column($filtered, 'ytd_days')) / count($filtered)) : 0;
$high_demand = count(array_filter($filtered, fn($c) => $c['requests_down'] > 0));
?>
<div class="stats">
    <div class="stat"><strong><?= count($filtered) ?></strong>Showing</div>
    <div class="stat"><strong>$<?= number_format($total_cost, 2) ?></strong>Total Rental Value</div>
    <div class="stat"><strong><?= $avg_ytd ?></strong>Avg YTD Days</div>
    <div class="stat"><strong><?= $high_demand ?></strong>With Requests Down</div>
</div>

<div class="table-wrap">
    <?php if (empty($filtered)): ?>
        <div class="no-results"><span class="icon">🎭</span>No costumes match your search.</div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th><?= sortLink('number', 'Costume #', $sort, $dir) ?></th>
                <th><?= sortLink('description', 'Description', $sort, $dir) ?></th>
                <th><?= sortLink('suit', 'Suit #', $sort, $dir) ?></th>
                <th><?= sortLink('color', 'Color', $sort, $dir) ?></th>
                <th><?= sortLink('cost', 'Cost', $sort, $dir) ?></th>
                <th><?= sortLink('checked_out', 'Checked Out', $sort, $dir) ?></th>
                <th><?= sortLink('due_date', 'Due Date', $sort, $dir) ?></th>
                <th><?= sortLink('ytd_days', 'YTD Days', $sort, $dir) ?></th>
                <th><?= sortLink('type', 'Type', $sort, $dir) ?></th>
                <th><?= sortLink('requests_down', 'Req. Down', $sort, $dir) ?></th>
            </tr>
        </thead>
        <tbody>
        <?php
        $colorMap = [
            'Blue' => '#4a7fc1', 'Dk. Brown' => '#6b4226', 'Black' => '#555',
            'Light Blue' => '#7ab3d9', 'Dark Green' => '#2d6b3c', 'White/purple' => '#9b7fc1',
            'Green' => '#4a9b5c', 'Multi' => '#c9a84c',
            'Orange' => '#d47a2a', 'Red' => '#c94c4c', 'Blue/white' => '#6a9fd4',
        ];
        $maxYtd = max(array_column($costumes, 'ytd_days'));
        foreach ($filtered as $c):
            $dotColor = $colorMap[$c['color']] ?? '#888';
            $ytdPct = round(($c['ytd_days'] / $maxYtd) * 100);
        ?>
        <tr>
            <td class="td-num"><?= $c['number'] ?></td>
            <td class="td-desc"><?= htmlspecialchars($c['description']) ?></td>
            <td style="color:var(--text-muted)"><?= str_pad($c['suit'], 2, '0', STR_PAD_LEFT) ?></td>
            <td>
                <span class="color-dot" style="background:<?= $dotColor ?>"></span>
                <?= htmlspecialchars($c['color']) ?>
            </td>
            <td class="td-cost">$<?= number_format($c['cost'], 2) ?></td>
            <td><?= $c['checked_out'] ?></td>
            <td><?= $c['due_date'] ?></td>
            <td>
                <div class="ytd-bar">
                    <span><?= $c['ytd_days'] ?></span>
                    <div class="ytd-track"><div class="ytd-fill" style="width:<?= $ytdPct ?>%"></div></div>
                </div>
            </td>
            <td>
                <span class="badge <?= $c['type'] === 'Trendy' ? 'badge-trendy' : 'badge-standard' ?>">
                    <?= $c['type'] ?>
                </span>
            </td>
            <td>
                <?php if ($c['requests_down'] > 0): ?>
                    <span class="requests-badge req-pos"><?= $c['requests_down'] ?></span>
                <?php else: ?>
                    <span class="requests-badge req-0">—</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

</body>
</html>