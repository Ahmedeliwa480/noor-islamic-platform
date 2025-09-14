        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <i class="fas fa-mosque"></i>
                </div>
                <h3><?php echo SITE_NAME; ?></h3>
                <p><?php echo CHARITY_NOTE; ?></p>
                
                <div class="copyright">
                    <p>جميع الحقوق محفوظة &copy; <span id="current-year"><?php echo date('Y'); ?></span></p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Set current year in footer
        document.getElementById('current-year').textContent = new Date().getFullYear();
        
        // Tasbeeh counter functionality
        let tasbeehCount = 0;
        const counterDisplay = document.querySelector('.counter-display');
        
        function incrementTasbeeh() {
            tasbeehCount++;
            if (counterDisplay) {
                counterDisplay.textContent = tasbeehCount;
                
                // Animation effect
                counterDisplay.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    counterDisplay.style.transform = 'scale(1)';
                }, 200);
            }
        }
        
        function resetTasbeeh() {
            tasbeehCount = 0;
            if (counterDisplay) {
                counterDisplay.textContent = tasbeehCount;
            }
        }
        
        // Tab switching functionality
        function switchTab(tabName) {
            // Remove active class from all tabs
            const tabs = document.querySelectorAll('.tab-btn');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Add active class to clicked tab
            event.target.classList.add('active');
            
            // In a real application, you would load content based on the tab
            // For demonstration, we'll just show an alert
            alert(`تم التبديل إلى ${tabName === 'morning' ? 'أذكار الصباح' : tabName === 'evening' ? 'أذكار المساء' : 'أذكار النوم'}`);
        }
    </script>
</body>
</html>