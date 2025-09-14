<?php
ob_start();
require_once 'includes/header.php';
ob_end_flush();
?>

<h2 class="section-title">القرآن الكريم</h2>

<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
    <div style="display: grid; grid-template-columns: 1fr auto auto; gap: 15px; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0; color: var(--primary-color);">تصفح القرآن الكريم</h3>

        <!-- زر فتح Tanzil -->
        <div>
            <button id="open-tanzil-btn" class="btn btn-outline" 
                    style="padding: 8px 12px; border-radius: 4px; cursor: pointer;"
                    title="افتح في Tanzil">
                <i class="fas fa-external-link-alt"></i> افتح في Tanzil
            </button>
        </div>

        <!-- قائمة كل السور -->
        <div>
            <select id="surah-selector" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">اختر سورة...</option>
                <?php 
                // إنشاء القائمة ديناميكياً 1–114
                $surahNames = [
                    "الفاتحة","البقرة","آل عمران","النساء","المائدة","الأنعام","الأعراف","الأنفال","التوبة","يونس","هود","يوسف","الرعد","إبراهيم","الحجر","النحل","الإسراء","الكهف","مريم","طه","الأنبياء","الحج","المؤمنون","النور","الفرقان","الشعراء","النمل","القصص","العنكبوت","الروم","لقمان","السجدة","الأحزاب","سبأ","فاطر","يس","الصافات","ص","الزمر","غافر","فصلت","الشورى","الزخرف","الدخان","الجاثية","الأحقاف","محمد","الفتح","الحجرات","ق","الذاريات","الطور","النجم","القمر","الرحمن","الواقعة","الحديد","المجادلة","الحشر","الممتحنة","الصف","الجمعة","المنافقون","التغابن","الطلاق","التحريم","الملك","القلم","الحاقة","المعارج","نوح","الجن","المزمل","المدثر","القيامة","الإنسان","المرسلات","النبأ","النازعات","عبس","التكوير","الانفطار","المطففين","الانشقاق","البروج","الطارق","الأعلى","الغاشية","الفجر","البلد","الشمس","الليل","الضحى","الشرح","التين","العلق","القدر","البينة","الزلزلة","العاديات","القارعة","التكاثر","العصر","الهمزة","الفيل","قريش","الماعون","الكوثر","الكافرون","النصر","المسد","الإخلاص","الفلق","الناس"
                ];
                for ($i=1; $i<=114; $i++) {
                    echo "<option value='$i'>سورة {$surahNames[$i-1]}</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div id="quran-content" style="margin-top: 30px; text-align: center;">
        <div id="loading" style="display: none; color: var(--primary-color);">
            <i class="fas fa-spinner fa-spin"></i> جاري تحميل الآيات...
        </div>
        <div id="quran-result"></div>
        <div id="play-surah-container" style="margin-top:15px; display:none;">
            <button id="play-surah-btn" class="btn btn-primary">
                <i class="fas fa-play"></i> تشغيل السورة كاملة
            </button>
        </div>
    </div>
</div>

<script>
let currentAyahs = []; // نخزن الآيات مع روابط الصوت
let audioPlayer = null;
let currentIndex = 0;

// تحميل السورة
function loadSurah(surahNumber) {
    if (!surahNumber) return;
    
    const loadingElement = document.getElementById('loading');
    const resultElement = document.getElementById('quran-result');
    
    loadingElement.style.display = 'block';
    resultElement.innerHTML = '';
    document.getElementById('play-surah-container').style.display = 'none';

    fetch(`https://api.alquran.cloud/v1/surah/${surahNumber}/ar.alafasy`)
        .then(response => response.json())
        .then(data => {
            loadingElement.style.display = 'none';
            
            if (data.code === 200 && data.data) {
                const surah = data.data;
                currentAyahs = surah.ayahs; // نخزن الآيات الحالية
                currentIndex = 0;

                let html = `
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h3 style="color: var(--primary-color);">سورة ${surah.englishName} (${surah.name})</h3>
                        <p>عدد الآيات: ${surah.numberOfAyahs} | نوع السورة: ${surah.revelationType === 'Meccan' ? 'مكية' : 'مدنية'}</p>
                    </div>
                    <div style="text-align: right; line-height: 2.5; font-size: 1.3rem;">
                `;
                
                surah.ayahs.forEach(ayah => {
                    html += `
                        <div style="margin-bottom: 20px; padding: 15px; border-bottom: 1px solid #eee;">
                            <div style="margin-bottom: 10px;">${ayah.text}</div>
                            <div style="color: var(--secondary-color); font-size: 0.9rem; display: flex; justify-content: space-between;">
                                <span>الآية ${ayah.numberInSurah}</span>
                                <div>
                                    <button onclick="playAudio('${ayah.audio}')" 
                                            style="background: none; border: none; color: var(--primary-color); cursor: pointer;">
                                        <i class="fas fa-play"></i> استمع
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                html += `</div>`;
                resultElement.innerHTML = html;

                // إظهار زر تشغيل السورة كاملة
                document.getElementById('play-surah-container').style.display = 'block';
            } else {
                resultElement.innerHTML = `<div style="color: #e74c3c;">لم يتم العثور على آيات</div>`;
            }
        })
        .catch(error => {
            loadingElement.style.display = 'none';
            console.error('Error:', error);
            resultElement.innerHTML = `<div style="color: #e74c3c;">حدث خطأ في تحميل السورة</div>`;
        });
}

// تشغيل آية مفردة
function playAudio(url) {
    if (audioPlayer) audioPlayer.pause();
    audioPlayer = new Audio(url);
    audioPlayer.play().catch(err => console.error(err));
}

// تشغيل السورة كاملة
function playSurah() {
    if (!currentAyahs.length) return;
    if (audioPlayer) audioPlayer.pause();
    currentIndex = 0;

    function playNext() {
        if (currentIndex < currentAyahs.length) {
            audioPlayer = new Audio(currentAyahs[currentIndex].audio);
            audioPlayer.onended = () => {
                currentIndex++;
                playNext();
            };
            audioPlayer.play().catch(err => console.error(err));
        }
    }
    playNext();
}

// الاستماع للتغييرات
const surahSelector = document.getElementById('surah-selector');
surahSelector.addEventListener('change', e => {
    loadSurah(e.target.value);
});

// زر Tanzil
document.getElementById('open-tanzil-btn').addEventListener('click', function() {
    const selected = surahSelector.value;
    const url = selected ? `https://tanzil.net/#${selected}:1` : 'https://tanzil.net/#19:1';
    window.open(url, '_blank', 'noopener,noreferrer');
});

// زر تشغيل السورة كاملة
document.getElementById('play-surah-btn').addEventListener('click', playSurah);
</script>

<?php
require_once 'includes/footer.php';
?>
