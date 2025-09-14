// Set current year in footer
document.getElementById('current-year').textContent = new Date().getFullYear();

// Tasbeeh counter functionality
let tasbeehCount = 0;
const counterDisplay = document.querySelector('.counter-display');

function incrementTasbeeh() {
    tasbeehCount++;
    counterDisplay.textContent = tasbeehCount;
    
    // Animation effect
    counterDisplay.style.transform = 'scale(1.2)';
    setTimeout(() => {
        counterDisplay.style.transform = 'scale(1)';
    }, 200);

    // إرسال العد إلى الخادم (PHP) عبر AJAX
    fetch('../tasbeeh.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'increment=1'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('تم تحديث العد');
        }
    });
}

function resetTasbeeh() {
    tasbeehCount = 0;
    counterDisplay.textContent = tasbeehCount;
    
    // إعادة تعيين في الخادم
    fetch('../tasbeeh.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'reset=1'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('تم إعادة تعيين العد');
        }
    });
}

// Tab switching functionality
function switchTab(tabName) {
    // Remove active class from all tabs
    const tabs = document.querySelectorAll('.tab-btn');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    // Add active class to clicked tab
    event.target.classList.add('active');
    
    // في تطبيق حقيقي، يمكن جلب المحتوى من الخادم
    // هنا فقط عرض تنبيه للتوضيح
    alert(`تم التبديل إلى ${tabName === 'morning' ? 'أذكار الصباح' : tabName === 'evening' ? 'أذكار المساء' : 'أذكار النوم'}`);
}

// Simulate user login state (for demonstration)
const loginBtn = document.querySelector('.user-actions .btn-outline');
const registerBtn = document.querySelector('.user-actions .btn-primary');

if (loginBtn) {
    loginBtn.addEventListener('click', () => {
        window.location.href = '../login.php';
    });
}

if (registerBtn) {
    registerBtn.addEventListener('click', () => {
        window.location.href = '../register.php';
    });
}

// تنبيهات يومية بسيطة (مثال)
setInterval(function() {
    const now = new Date();
    if (now.getHours() === 6 && now.getMinutes() === 0) {
        alert('تذكير: أذكار الصباح');
    } else if (now.getHours() === 18 && now.getMinutes() === 0) {
        alert('تذكير: أذكار المساء');
    }
}, 60000); // فحص كل دقيقة