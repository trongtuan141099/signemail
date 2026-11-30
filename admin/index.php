<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

$user = require_admin();
$db = db();
$stats = [
    ['Mẫu chữ ký', (int) $db->query('SELECT COUNT(*) FROM templates')->fetchColumn(), 'templates.php'],
    ['Bài đã xuất bản', (int) $db->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn(), 'posts.php'],
    ['Lượt click affiliate', (int) $db->query('SELECT COALESCE(SUM(clicks),0) FROM ads')->fetchColumn(), 'ads.php'],
];
$today = activity_start(1);
$end = $today;
$start = activity_start(($_GET['days'] ?? '') === '14' ? 14 : 30);
$rangeError = '';
function report_date($date): bool {
    if (!is_string($date) || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$date)) return false;
    [$year,$month,$day] = array_map('intval',explode('-',$date));
    return checkdate($month,$day,$year);
}
if (isset($_GET['from']) || isset($_GET['to'])) {
    $from = $_GET['from'] ?? '';
    $to = $_GET['to'] ?? '';
    if (report_date($from) && report_date($to) && $from <= $to && $to <= $today
        && (new DateTimeImmutable($from))->diff(new DateTimeImmutable($to))->days < 366) {
        [$start,$end] = [$from,$to];
    } else {
        $rangeError = 'Chọn khoảng hợp lệ tối đa 366 ngày, kết thúc chậm nhất hôm nay. Đang hiển thị khoảng mặc định.';
    }
}
$summary = $db->prepare("SELECT SUM(CASE WHEN day=? THEN total END), SUM(CASE WHEN day=? THEN total END),
    SUM(CASE WHEN day>=? THEN total END), SUM(total) FROM activity_counts WHERE event='view'");
$summary->execute([activity_start(1),activity_start(2),activity_start(7)]);
$totals = $summary->fetch(PDO::FETCH_NUM);
$views = $db->prepare("SELECT day,SUM(total) FROM activity_counts WHERE event='view' AND day BETWEEN ? AND ? GROUP BY day");
$views->execute([$start,$end]);
$dailyViews = $views->fetchAll(PDO::FETCH_KEY_PAIR);
$visitors = $db->prepare('SELECT day,visitors FROM traffic_days WHERE day BETWEEN ? AND ?');
$visitors->execute([$start,$end]);
$dailyVisitors = $visitors->fetchAll(PDO::FETCH_KEY_PAIR);
$firstTracked = $db->query('SELECT MIN(day) FROM traffic_days')->fetchColumn();
$series = [];
for ($date = new DateTimeImmutable($start); $date->format('Y-m-d') <= $end; $date = $date->modify('+1 day')) {
    $day = $date->format('Y-m-d');
    $series[] = [$day, (int) ($dailyViews[$day] ?? 0), $firstTracked && $day >= $firstTracked ? (int) ($dailyVisitors[$day] ?? 0) : null];
}
$activity = $db->prepare("SELECT a.entity,p.path,SUM(a.total) AS total,
    SUM(COALESCE(e.samples,0)) AS samples,SUM(COALESCE(e.seconds,0)) AS seconds,SUM(COALESCE(e.engaged,0)) AS engaged
    FROM activity_counts a LEFT JOIN traffic_paths p ON p.entity=a.entity
    LEFT JOIN traffic_engagement e ON e.day=a.day AND e.entity=a.entity
    WHERE a.event='view' AND a.day BETWEEN ? AND ? GROUP BY a.entity,p.path ORDER BY total DESC,a.entity");
$activity->execute([$start,$end]);
$pages = $activity->fetchAll();
$selection = $db->prepare("SELECT t.name,SUM(a.total) AS total FROM activity_counts a JOIN templates t ON t.id=CAST(a.entity AS INTEGER)
    WHERE a.event='select' AND a.day BETWEEN ? AND ? GROUP BY t.id ORDER BY total DESC,t.id LIMIT 10");
$selection->execute([$start,$end]);
$popular = $selection->fetchAll();
function average_time(int $seconds,int $samples): string {
    if (!$samples) return 'Chưa đo';
    $avg = (int)round($seconds/$samples);
    return intdiv($avg,60).' phút '.($avg%60).' giây';
}
$samples = array_sum(array_column($pages,'samples'));
$seconds = array_sum(array_column($pages,'seconds'));
$postTitles = $db->query('SELECT slug,title FROM posts')->fetchAll(PDO::FETCH_KEY_PAIR);
$pageNames = ['editor'=>'Trình tạo chữ ký', 'blog'=>'Cẩm nang', 'qr-tools'=>'Tạo QR, mã vạch và danh thiếp', 'handwriting'=>'Chữ ký viết tay'];
admin_header('Tổng quan', 'index.php', $user);
?>
<div class="admin-heading"><div><h1>Tổng quan</h1><p>Đăng nhập với tài khoản <?= h($user['username']) ?>.</p></div><a class="button button-secondary" href="<?= h(linkto()) ?>">Xem website</a></div>
<div class="admin-cards">
    <?php foreach ($stats as [$label,$count,$file]): ?>
    <a class="admin-card stat-card" href="<?= h(linkto('admin/' . $file)) ?>"><strong><?= number_format($count, 0, ',', '.') ?></strong><span><?= h($label) ?></span></a>
    <?php endforeach; ?>
</div>

<section id="activity" class="admin-card admin-stack activity-report">
    <div class="admin-card-heading"><h2>Thống kê lượt truy cập (Traffic)</h2></div>
    <p>Các lượt xem, thời gian xem, lượt chọn mẫu và lượt nhấp affiliate từ trình duyệt đang đăng nhập quản trị được loại khỏi số liệu mới.</p>
    <div class="traffic-cards">
    <?php foreach (['Hôm nay','Hôm qua','7 ngày gần nhất','Toàn thời gian'] as $i=>$label): ?>
        <div class="admin-card stat-card"><span><?= h($label) ?></span><strong><?= number_format((int)$totals[$i],0,',','.') ?></strong><small>Lượt xem trang</small></div>
    <?php endforeach; ?>
    </div>
    <h3>Phân tích nội dung theo ngày</h3>
    <form method="get" action="#activity">
        <label>Từ ngày <input required type="date" name="from" max="<?= h($today) ?>" value="<?= h($start) ?>"></label>
        <label>Đến ngày <input required type="date" name="to" max="<?= h($today) ?>" value="<?= h($end) ?>"></label>
        <button class="button button-secondary">Xem thống kê</button>
    </form>
    <?php if ($rangeError): ?><p role="alert"><?= h($rangeError) ?></p><?php endif; ?>
    <nav aria-label="Khoảng thống kê nhanh"><?php foreach ([1,7,14,30] as $n): ?>
        <a class="button button-secondary" href="?from=<?= activity_start($n) ?>&amp;to=<?= $today ?>#activity"><?= $n===1?'Hôm nay':$n.' ngày' ?></a>
    <?php endforeach; ?></nav>
    <p><strong><?= number_format(array_sum($dailyViews)) ?> lượt xem</strong> từ <?= h($start) ?> đến <?= h($end) ?> · Thời gian xem trung bình <strong><?= h(average_time((int)$seconds,(int)$samples)) ?></strong>.</p>
    <p>Trung bình tính trên <?= number_format($samples) ?> lượt có tín hiệu thời gian. Chỉ tính khi trang hiển thị trên màn hình. Lượt từ 30 giây là số lượt có tổng thời gian hiển thị ít nhất 30 giây. Các lượt trước khi bật đo vẫn có trong tổng lượt xem.</p>
    <div class="traffic-chart"><canvas id="traffic-chart" aria-label="Lượt xem và khách duy nhất mỗi ngày" role="img"></canvas></div>
    <script type="application/json" id="traffic-data"><?= json_encode($series,JSON_THROW_ON_ERROR) ?></script>
    <script defer src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>
    <script defer src="<?= h(asset_url('admin/traffic.js')) ?>"></script>
    <details><summary>Số liệu theo ngày (giờ Việt Nam)</summary><table class="admin-table"><thead><tr><th>Ngày</th><th>Lượt xem</th><th>Khách duy nhất</th></tr></thead><tbody>
    <?php foreach (array_reverse($series) as [$day,$pv,$uv]): ?><tr><td><?= h($day) ?></td><td><?= $pv ?></td><td><?= $uv ?? 'Chưa đo' ?></td></tr><?php endforeach; ?></tbody></table></details>
    <div class="admin-fields">
        <div class="admin-overflow">
            <h3>Nội dung được quan tâm · xếp theo lượt xem</h3>
            <table class="admin-table"><thead><tr><th scope="col">Trang</th><th scope="col">Lượt xem</th><th scope="col">Lượt có đo</th><th scope="col">Xem trung bình</th><th scope="col">Lượt từ 30 giây</th></tr></thead><tbody>
            <?php foreach ($pages as $page): ?>
            <tr><td><?= h($pageNames[$page['entity']] ?? $postTitles[substr($page['entity'],5)] ?? $page['entity']) ?><br><small><?= h($page['path'] ?? ($page['entity']==='editor' ? linkto() : ($page['entity']==='blog' ? linkto('blog.php') : post_url(substr($page['entity'],5))))) ?></small></td><td><?= number_format((int) $page['total'],0,',','.') ?></td><td><?= (int)$page['samples'] ?></td><td><?= h(average_time((int)$page['seconds'],(int)$page['samples'])) ?></td><td><?= $page['samples'] ? (int)$page['engaged'] : '—' ?></td></tr>
            <?php endforeach; if (!$pages): ?><tr><td colspan="5">Chưa có lượt xem.</td></tr><?php endif; ?>
            </tbody></table>
        </div>
        <div class="admin-overflow">
            <h3>Mẫu chữ ký được chọn trong khoảng đã lọc</h3>
            <table class="admin-table"><thead><tr><th scope="col">Mẫu thường được chọn</th><th scope="col">Lượt chọn</th></tr></thead><tbody>
            <?php foreach ($popular as $model): ?>
            <tr><td><?= h($model['name']) ?></td><td><?= number_format((int) $model['total'],0,',','.') ?></td></tr>
            <?php endforeach; if (!$popular): ?><tr><td colspan="2">Chưa có lượt chọn.</td></tr><?php endif; ?>
            </tbody></table>
        </div>
    </div>
</section>
<?php admin_footer(); ?>
