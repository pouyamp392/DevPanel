<?php

require_once 'db.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_name = $_SESSION['user'][0]['name'];
$user_id = $_SESSION['user'][0]['id'];

// --- یادداشت‌ها ---
$stmt = $db->prepare("SELECT COUNT(*) FROM posts WHERE user_id = :uid");
$stmt->execute([':uid' => $user_id]);
$not_count = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT id, title, color, created_at FROM posts WHERE user_id = :uid ORDER BY created_at DESC LIMIT 4");
$stmt->execute([':uid' => $user_id]);
$recent_notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- تسک‌ها ---
$stmt = $db->prepare("SELECT status FROM tasks WHERE user_id = :uid");
$stmt->execute([':uid' => $user_id]);
$all_tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
$task_total = count($all_tasks);
$task_todo = count(array_filter($all_tasks, fn($t) => $t['status'] === 'todo'));
$task_doing = count(array_filter($all_tasks, fn($t) => $t['status'] === 'doing'));
$task_done = count(array_filter($all_tasks, fn($t) => $t['status'] === 'done'));
$task_pct = $task_total > 0 ? round(($task_done / $task_total) * 100) : 0;
$todo_pct = $task_total > 0 ? round(($task_todo / $task_total) * 100) : 0;
$doing_pct = $task_total > 0 ? round(($task_doing / $task_total) * 100) : 0;

// تسک‌های سررسید گذشته
$stmt = $db->prepare("SELECT id, title, due_date FROM tasks WHERE user_id = :uid AND status != 'done' AND due_date < CURDATE() ORDER BY due_date ASC");
$stmt->execute([':uid' => $user_id]);
$overdue_tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// تسک‌های سررسید فردا و امروز
$stmt = $db->prepare("SELECT id, title, due_date FROM tasks WHERE user_id = :uid AND status != 'done' AND due_date >= CURDATE() AND due_date <= DATE_ADD(CURDATE(), INTERVAL 2 DAY) ORDER BY due_date ASC LIMIT 3");
$stmt->execute([':uid' => $user_id]);
$soon_tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- اسنیپت‌ها ---
$stmt = $db->prepare("SELECT COUNT(*) FROM snippets WHERE user_id = :uid");
$stmt->execute([':uid' => $user_id]);
$snp_count = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT language, COUNT(*) as cnt FROM snippets WHERE user_id = :uid GROUP BY language ORDER BY cnt DESC LIMIT 5");
$stmt->execute([':uid' => $user_id]);
$snp_langs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// زمان نسبی
function timeAgo($datetime)
{
    $diff = time() - strtotime($datetime);
    if ($diff < 3600)
        return 'کمتر از یک ساعت پیش';
    if ($diff < 86400)
        return round($diff / 3600) . ' ساعت پیش';
    if ($diff < 172800)
        return 'دیروز';
    if ($diff < 604800)
        return round($diff / 86400) . ' روز پیش';
    return 'هفته پیش';
}

$colors = ['blue' => '#5b7cfa', 'green' => '#10b981', 'purple' => '#8b5cf6', 'pink' => '#ec4899', 'orange' => '#f97316', 'cyan' => '#06b6d4'];
?>

    <div class="wrap dashboard-app">

        <div class="greeting">
            <h1>خوش اومدی، <?= htmlspecialchars($user_name) ?> 👋</h1>
            <p>امروز چه کارایی داری؟</p>
        </div>

        <!-- STAT CARDS -->
        <div class="stats">
            <div class="stat-card">
                <div class="top">
                    <span class="label">یادداشت‌ها</span>
                    <div class="icon ic-blue"><i class="fas fa-note-sticky"></i></div>
                </div>
                <div class="num"><?= $not_count ?></div>
                <div class="sub">کل یادداشت‌ها</div>
            </div>
            <div class="stat-card">
                <div class="top">
                    <span class="label">تسک‌ها</span>
                    <div class="icon ic-green"><i class="fas fa-list-check"></i></div>
                </div>
                <div class="num"><?= $task_done ?> <span style="font-size:16px;color:#4a5568;font-weight:400;">/
                        <?= $task_total ?></span></div>
                <div class="sub"><?= $task_pct ?>٪ انجام شده</div>
            </div>
            <div class="stat-card">
                <div class="top">
                    <span class="label">اسنیپت‌ها</span>
                    <div class="icon ic-purple"><i class="fas fa-code"></i></div>
                </div>
                <div class="num"><?= $snp_count ?></div>
                <div class="sub"><?= count($snp_langs) ?> زبان مختلف</div>
            </div>
            <div class="stat-card">
                <div class="top">
                    <span class="label">سررسید گذشته</span>
                    <div class="icon ic-red"><i class="fas fa-circle-exclamation"></i></div>
                </div>
                <div class="num <?= count($overdue_tasks) > 0 ? 'num-red' : '' ?>"><?= count($overdue_tasks) ?></div>
                <div class="sub"><?= count($overdue_tasks) > 0 ? 'نیاز به توجه داره' : 'همه چیز اوکیه ✓' ?></div>
            </div>
        </div>

        <!-- GRID -->
        <div class="grid">

            <!-- COL 1: تسک‌ها + زبان‌ها -->
            <div class="panel">
                <div class="panel-title">وضعیت تسک‌ها</div>

                <?php if ($task_total === 0): ?>
                    <p style="color:#4a5568;font-size:13px;">هنوز تسکی نداری</p>
                <?php else: ?>
                    <div class="prog-row">
                        <div class="prog-meta"><span>انجام نشده</span><span><?= $task_todo ?></span></div>
                        <div class="prog-bar">
                            <div class="prog-fill" style="width:<?= $todo_pct ?>%;background:#5b7cfa;"></div>
                        </div>
                    </div>
                    <div class="prog-row">
                        <div class="prog-meta"><span>در جریان</span><span><?= $task_doing ?></span></div>
                        <div class="prog-bar">
                            <div class="prog-fill" style="width:<?= $doing_pct ?>%;background:#f59e0b;"></div>
                        </div>
                    </div>
                    <div class="prog-row" style="margin-bottom:0">
                        <div class="prog-meta"><span>انجام شده</span><span><?= $task_done ?></span></div>
                        <div class="prog-bar">
                            <div class="prog-fill" style="width:<?= $task_pct ?>%;background:#10b981;"></div>
                        </div>
                    </div>
                <?php endif; ?>

                <hr class="divider">

                <div class="panel-title">زبان‌های اسنیپت</div>
                <?php if (empty($snp_langs)): ?>
                    <p style="color:#4a5568;font-size:13px;">هنوز اسنیپتی نداری</p>
                <?php else: ?>
                    <div class="badges">
                        <?php foreach ($snp_langs as $i => $lang): ?>
                            <span class="badge <?= $i === 0 ? 'badge-blue' : 'badge-gray' ?>">
                                <?= htmlspecialchars($lang['language']) ?> × <?= $lang['cnt'] ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- COL 2: یادداشت‌های اخیر -->
            <div class="panel">
                <div class="panel-title">آخرین یادداشت‌ها</div>
                <?php if (empty($recent_notes)): ?>
                    <p style="color:#4a5568;font-size:13px;">هنوز یادداشتی نداری</p>
                <?php else: ?>
                    <?php foreach ($recent_notes as $note):
                        $dot = $colors[$note['color']] ?? '#5b7cfa';
                        ?>
                        <div class="note-item">
                            <div class="dot" style="background:<?= $dot ?>;"></div>
                            <div style="min-width:0;">
                                <div class="note-title"><?= htmlspecialchars($note['title']) ?></div>
                                <div class="note-time"><?= timeAgo($note['created_at']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- COL 3: تسک‌های فوری -->
            <div class="panel">
                <div class="panel-title">تسک‌های فوری</div>

                <?php if (empty($overdue_tasks) && empty($soon_tasks)): ?>
                    <div class="urgent-card urgent-green">
                        <div class="urgent-title">همه تسک‌ها اوکیه ✓</div>
                        <div class="urgent-sub">سررسید نزدیکی نداری</div>
                    </div>
                <?php endif; ?>

                <?php foreach ($overdue_tasks as $t): ?>
                    <div class="urgent-card urgent-red">
                        <div class="urgent-title"><?= htmlspecialchars($t['title']) ?></div>
                        <div class="urgent-sub"><?= date('j M', strtotime($t['due_date'])) ?> سررسید بود</div>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($soon_tasks as $t): ?>
                    <div class="urgent-card urgent-yellow">
                        <div class="urgent-title"><?= htmlspecialchars($t['title']) ?></div>
                        <div class="urgent-sub">سررسید: <?= date('j M', strtotime($t['due_date'])) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>