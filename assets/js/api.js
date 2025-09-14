// دالة للاتصال بالـ API
async function callAPI(endpoint, params = {}) {
    try {
        const queryString = new URLSearchParams(params).toString();
        const url = `/api/${endpoint}${queryString ? '?' + queryString : ''}`;
        
        const response = await fetch(url);
        const data = await response.json();
        
        return data;
    } catch (error) {
        console.error('Error calling API:', error);
        return { success: false, message: 'حدث خطأ في الاتصال بالخادم' };
    }
}

// دوال خاصة بالقرآن
const QuranAPI = {
    // الحصول على قائمة السور
    getSurahs: async function() {
        return await callAPI('quran_api.php', { action: 'get_surahs' });
    },
    
    // الحصول على سورة محددة
    getSurah: async function(surahNumber) {
        return await callAPI('quran_api.php', { action: 'get_surah', surah_number: surahNumber });
    },
    
    // جلب سورة من API الخارجي
    fetchSurah: async function(surahNumber) {
        return await callAPI('quran_api.php', { action: 'fetch_surah', surah_number: surahNumber });
    },
    
    // البحث في القرآن
    search: async function(keyword) {
        return await callAPI('quran_api.php', { action: 'search', keyword: keyword });
    }
};

// دوال خاصة بالأحاديث
const HadithAPI = {
    // الحصول على مجموعات الأحاديث
    getCollections: async function() {
        return await callAPI('hadith_api.php', { action: 'get_collections' });
    },
    
    // الحصول على التصنيفات
    getCategories: async function() {
        return await callAPI('hadith_api.php', { action: 'get_categories' });
    },
    
    // الحصول على الرواة
    getNarrators: async function() {
        return await callAPI('hadith_api.php', { action: 'get_narrators' });
    },
    
    // الحصول على الأحاديث مع الفلاتر
    getHadiths: async function(filters = {}) {
        const params = { action: 'get_hadiths', ...filters };
        return await callAPI('hadith_api.php', params);
    },
    
    // البحث في الأحاديث
    search: async function(keyword, filters = {}) {
        const params = { action: 'search', keyword: keyword, ...filters };
        return await callAPI('hadith_api.php', params);
    },
    
    // جلب أحاديث من API الخارجي
    fetchFromAPI: async function(collection, hadithNumber = null) {
        const params = { action: 'fetch_from_api', collection: collection };
        if (hadithNumber) params.hadith_number = hadithNumber;
        
        return await callAPI('hadith_api.php', params);
    }
};

// دالة لعرض نتائج القرآن
function displayQuranResults(results, container) {
    if (!results || !results.length) {
        container.innerHTML = '<p>لا توجد نتائج</p>';
        return;
    }
    
    let html = '';
    results.forEach(ayah => {
        html += `
            <div class="ayah-result">
                <div class="ayah-text">${ayah.text_ar}</div>
                <div class="ayah-info">
                    سورة ${ayah.surah_name} - الآية ${ayah.ayah_number}
                    ${ayah.translation ? `<div class="translation">${ayah.translation}</div>` : ''}
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// دالة لعرض نتائج الأحاديث
function displayHadithResults(results, container) {
    if (!results || !results.length) {
        container.innerHTML = '<p>لا توجد نتائج</p>';
        return;
    }
    
    let html = '';
    results.forEach(hadith => {
        html += `
            <div class="hadith-result">
                <div class="hadith-text">${hadith.text}</div>
                <div class="hadith-info">
                    ${hadith.source ? `المصدر: ${hadith.source}` : ''}
                    ${hadith.sahabi_name ? ` | الراوي: ${hadith.sahabi_name}` : ''}
                    ${hadith.category ? ` | التصنيف: ${hadith.category}` : ''}
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// تهيئة البحث عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة بحث القرآن إذا كان موجوداً في الصفحة
    const quranSearchForm = document.getElementById('quran-search-form');
    const quranResultsContainer = document.getElementById('quran-results');
    
    if (quranSearchForm && quranResultsContainer) {
        quranSearchForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const keyword = document.getElementById('quran-search-keyword').value;
            
            if (keyword) {
                const result = await QuranAPI.search(keyword);
                if (result.success) {
                    displayQuranResults(result.results, quranResultsContainer);
                } else {
                    quranResultsContainer.innerHTML = `<p>${result.message}</p>`;
                }
            }
        });
    }
    
    // تهيئة بحث الأحاديث إذا كان موجوداً في الصفحة
    const hadithSearchForm = document.getElementById('hadith-search-form');
    const hadithResultsContainer = document.getElementById('hadith-results');
    
    if (hadithSearchForm && hadithResultsContainer) {
        hadithSearchForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const keyword = document.getElementById('hadith-search-keyword').value;
            const collection = document.getElementById('hadith-collection').value;
            const category = document.getElementById('hadith-category').value;
            
            const filters = {};
            if (collection) filters.collection = collection;
            if (category) filters.category = category;
            
            const result = await HadithAPI.search(keyword, filters);
            if (result.success) {
                displayHadithResults(result.results, hadithResultsContainer);
            } else {
                hadithResultsContainer.innerHTML = `<p>${result.message}</p>`;
            }
        });
    }
});