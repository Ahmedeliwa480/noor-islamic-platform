<?php
require_once 'includes/header.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'morning';

$api_url = "azkar_proxy.php?type=" . urlencode($type);
$response = @file_get_contents($api_url);

$adhkar = [];
if ($response !== false) {
    $data = json_decode($response, true);
    if (!empty($data['adhkar'])) {
        $adhkar = $data['adhkar'];
    }
}
?>

<h2 class="section-title">
    <?php 
    if ($type == 'morning') echo 'أذكار الصباح';
    elseif ($type == 'evening') echo 'أذكار المساء';
    elseif ($type == 'sleep') echo 'أذكار النوم';
    else echo 'أذكار عامة';
    ?>
</h2>

<div class="adhkar-tabs">
    <a href="adhkar.php?type=morning" class="tab-btn <?= $type=='morning'?'active':'' ?>">أذكار الصباح</a>
    <a href="adhkar.php?type=evening" class="tab-btn <?= $type=='evening'?'active':'' ?>">أذكار المساء</a>
    <a href="adhkar.php?type=sleep" class="tab-btn <?= $type=='sleep'?'active':'' ?>">أذكار النوم</a>
    <a href="adhkar.php?type=general" class="tab-btn <?= $type=='general'?'active':'' ?>">أذكار عامة</a>
</div>

<div class="adhkar-content">
    <?php if (!empty($adhkar)): ?>
        <?php foreach ($adhkar as $dhikr): ?>
        <div class="dhikr-card">
            <p class="dhikr-text"><?= nl2br(htmlspecialchars($dhikr)) ?></p>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="dhikr-card">
            <p class="dhikr-text">⚠️ لم يتم العثور على أذكار.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
