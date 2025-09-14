<?php
require_once 'includes/header.php';
?>

<h2 class="section-title">الأحاديث النبوية</h2>

<div style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
    <div style="display: grid; grid-template-columns: 1fr auto; gap: 15px; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0; color: var(--primary-color);">ابحث في الأحاديث</h3>

        <!-- إدخال كلمة البحث -->
        <div>
            <input type="text" id="hadith-search-input" placeholder="أدخل كلمة للبحث..."
                   style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; width: 200px;">
            <button onclick="searchHadiths()" 
                    style="padding: 10px 15px; background-color: var(--primary-color); color: white; border: none; border-radius: 4px; cursor: pointer;">
                بحث
            </button>
        </div>
    </div>

    <div id="hadith-content" style="margin-top: 30px; text-align: center;">
        <div id="loading" style="display: none; color: var(--primary-color);">
            <i class="fas fa-spinner fa-spin"></i> جاري تحميل الأحاديث...
        </div>
        <div id="hadith-result"></div>
    </div>
</div>

<!-- ✅ تحميل jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function searchHadiths() {
    const keyword = document.getElementById('hadith-search-input').value.trim();
    if (!keyword) {
        alert("من فضلك أدخل كلمة للبحث");
        return;
    }

    const loadingElement = document.getElementById('loading');
    const resultElement = document.getElementById('hadith-result');

    loadingElement.style.display = 'block';
    resultElement.innerHTML = '';

    // ✅ استدعاء API الدرر السنية باستخدام JSONP
    $.ajax({
        url: `https://dorar.net/dorar_api.json?skey=${encodeURIComponent(keyword)}`,
        dataType: "jsonp",
        success: function(data) {
            loadingElement.style.display = 'none';

            if (data && data.ahadith) {
                let ahadith = data.ahadith;
                let keys = Object.keys(ahadith);

                if (keys.length > 0) {
                    let html = `
                        <div style="text-align: center; margin-bottom: 20px;">
                            <h3 style="color: var(--primary-color);">نتائج البحث عن: ${keyword}</h3>
                            <p>عدد النتائج: ${keys.length}</p>
                        </div>
                        <div style="text-align: right; line-height: 2; font-size: 1.1rem;">
                    `;

                    keys.forEach(key => {
                        let h = ahadith[key];
                        html += `
                            <div style="margin-bottom: 20px; padding: 15px; border-bottom: 1px solid #eee;">
                                <div style="margin-bottom: 10px;">${h.th}</div>
                                ${h.tk ? `<div style="color: var(--secondary-color); font-size: 0.9rem;">الحكم: ${h.tk}</div>` : ""}
                                ${h.ref ? `<div style="color: gray; font-size: 0.85rem;">المصدر: ${h.ref}</div>` : ""}
                            </div>
                        `;
                    });

                    html += `</div>`;
                    resultElement.innerHTML = html;
                } else {
                    resultElement.innerHTML = `<div style="color: #e74c3c;">لم يتم العثور على أحاديث</div>`;
                }
            } else {
                resultElement.innerHTML = `<div style="color: #e74c3c;">لم يتم العثور على أحاديث</div>`;
            }
        },
        error: function() {
            loadingElement.style.display = 'none';
            resultElement.innerHTML = `<div style="color: #e74c3c;">⚠️ حدث خطأ في تحميل الأحاديث</div>`;
        }
    });
}
</script>

<?php
require_once 'includes/footer.php';
?>
