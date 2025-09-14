<?php
require_once 'includes/header.php';
?>

<h2 class="section-title">مرحباً بك في المنصة الإسلامية الشاملة</h2>

<!-- Dashboard Grid -->
<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-pray"></i>
            <h3>أذكار الصباح</h3>
        </div>
        <div class="card-body">
            <p>أَعُوذُ بِاللَّهِ مِنَ الشَّيْطَانِ الرَّجِيمِ: اللَّهُ لَا إِلَٰهَ إِلَّا هُوَ الْحَيُّ الْقَيُّومُ...</p>
            <a href="adhkar.php?type=morning" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">قراءة المزيد</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-moon"></i>
            <h3>أذكار المساء</h3>
        </div>
        <div class="card-body">
            <p>أَمْسَيْنَا وَأَمْسَى الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ، وَحْدَهُ لَا شَرِيكَ لَهُ...</p>
            <a href="adhkar.php?type=evening" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">قراءة المزيد</a>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <i class="fas fa-book-quran"></i>
            <h3>آية اليوم</h3>
        </div>
        <div class="card-body">
            <p>إِنَّ مَعَ الْعُسْرِ يُسْرًا * فَإِنَّ مَعَ الْعُسْرِ يُسْرًا</p>
            <p class="dhikr-source">سورة الشرح (5-6)</p>
            <a href="quran.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">تلاوة</a>
        </div>
    </div>
</div>

<!-- Tasbeeh Counter -->
<h2 class="section-title">المسبحة الإلكترونية</h2>
<div class="tasbeeh-counter">
    <div class="counter-display">0</div>
    <div class="counter-controls">
        <button class="counter-btn" onclick="incrementTasbeeh()">+</button>
        <button class="counter-btn reset-btn" onclick="resetTasbeeh()"><i class="fas fa-redo"></i></button>
    </div>
    <p>اضغط على الزر (+) لتسجيل تسبيحة، يمكنك التسبيح بـ: سبحان الله، الحمد لله، الله أكبر</p>
    <?php if ($isLoggedIn): ?>
    <form id="tasbeeh-form" method="POST" action="save_tasbeeh.php" style="display: none;">
        <input type="hidden" name="count" id="tasbeeh-count" value="0">
        <button type="submit" id="tasbeeh-submit"></button>
    </form>
    <script>
        // عند الوصول إلى 10 تسبيحات، احفظها تلقائياً
        setInterval(() => {
            if (tasbeehCount > 0 && tasbeehCount % 10 === 0) {
                document.getElementById('tasbeeh-count').value = tasbeehCount;
                document.getElementById('tasbeeh-submit').click();
            }
        }, 1000);
    </script>
    <?php else: ?>
    <p><a href="login.php">سجل الدخول</a> لحفظ تسبيحاتك ومتابعتها</p>
    <?php endif; ?>
</div>

<!-- Daily Adhkar -->
<h2 class="section-title">الأذكار اليومية</h2>
<div class="adhkar-container">
    <div class="adhkar-tabs">
        <button class="tab-btn active" onclick="switchTab('morning')">أذكار الصباح</button>
        <button class="tab-btn" onclick="switchTab('evening')">أذكار المساء</button>
        <button class="tab-btn" onclick="switchTab('sleep')">أذكار النوم</button>
    </div>
    
    <div class="adhkar-content">
        <div id="morning-tab" class="tab-content">
            <?php
            $morningAdhkar = getAdhkarByType('morning', $conn);
            foreach ($morningAdhkar as $dhikr): ?>
            <div class="dhikr-card">
                <p class="dhikr-text"><?php echo $dhikr['content']; ?></p>
                <p class="dhikr-source"><?php echo $dhikr['source']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Features -->
<h2 class="section-title">مميزات المنصة</h2>
<div class="features">
    <div class="feature-card">
        <div class="feature-icon">
            <i class="fas fa-book"></i>
        </div>
        <h3>القرآن الكريم</h3>
        <p>استمع واقرأ القرآن الكريم مع التفسير والترجمة لمختلف اللغات</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">
            <i class="fas fa-hands-praying"></i>
        </div>
        <h3>الأذكار</h3>
        <p>أذكار الصباح والمساء وأذكار بعد الصلاة وأذكار النوم</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">
            <i class="fas fa-hands"></i>
        </div>
        <h3>المسبحة الإلكترونية</h3>
        <p>سجل تسبيحاتك اليومية وحافظ على أذكارك</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">
            <i class="fas fa-book-open"></i>
        </div>
        <h3>الأحاديث النبوية</h3>
        <p>تصفح الأحاديث النبوية مع شرحها ومصادرها</p>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>