<?php
declare(strict_types=1);
require __DIR__ . '/app-server.php';
require_once __DIR__ . '/tracker.php';

header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
if (($_SERVER['HTTP_X_SIGNEMAIL_EVENT'] ?? '') !== '1') {
    http_response_code(403);
    exit;
}

if (traffic_excluded()) {
    http_response_code(204);
    exit;
}
$event = $_POST['event'] ?? null;
$entity = $_POST['entity'] ?? null;
if (!is_string($event) || !is_string($entity) || strlen($entity) > 150) {
    http_response_code(422);
    exit;
}

$connection = db();
if ($event === 'duration') {
    $elapsed = filter_var($_POST['seconds'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>86400]]);
    if ($elapsed === false || !preg_match('/^[a-f0-9]{32}$/D', $entity)) { http_response_code(422); exit; }
    immediate_write($connection, static function () use ($connection, $entity, $elapsed): void {
        $q = $connection->prepare('SELECT * FROM traffic_measurements WHERE token=? AND created>=?');
        $q->execute([$entity,time()-86400]);
        $row = $q->fetch();
        if (!$row) return;
        $total = min($elapsed, time()-(int)$row['created']+1);
        $previous = (int)$row['seconds'];
        if ($total <= $previous) return;
        $connection->prepare('UPDATE traffic_measurements SET seconds=? WHERE token=?')->execute([$total,$entity]);
        $connection->prepare('INSERT INTO traffic_engagement(day,entity,samples,seconds,engaged) VALUES (?,?,?,?,?)
            ON CONFLICT(day,entity) DO UPDATE SET samples=samples+excluded.samples,seconds=seconds+excluded.seconds,engaged=engaged+excluded.engaged')
            ->execute([$row['day'],$row['entity'],(int)($previous===0),$total-$previous,(int)($previous<30 && $total>=30)]);
    });
    http_response_code(204);
    exit;
}
if ($event === 'select' && preg_match('/^[1-9][0-9]{0,15}$/D', $entity)) {
    $check = $connection->prepare('SELECT 1 FROM templates WHERE id=? AND visible=1');
    $check->execute([$entity]);
    $valid = $check->fetchColumn();
} elseif ($event === 'view') {
    http_response_code(204);
    exit;
} else {
    $valid = false;
}
if (!$valid) {
    http_response_code(422);
    exit;
}

$connection->prepare('INSERT INTO activity_counts(day,event,entity,total) VALUES (?,?,?,1)
    ON CONFLICT(event,day,entity) DO UPDATE SET total=total+1')->execute([activity_start(1), $event, $entity]);
http_response_code(204);
