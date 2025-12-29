    </div> <!-- закрываем container -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <footer class="bg-dark text-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Пиролиз Мониторинг</h5>
                    <p>Система контроля и анализа пиролизных установок</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>&copy; 2024 Пиролиз Мониторинг. Все права защищены.</p>
                    <p>Версия 1.0</p>
                </div>
            </div>
        </div>
    </footer>
    
    <script>
    // Простые функции для улучшения UX
    document.addEventListener('DOMContentLoaded', function() {
        // Подсветка активного пункта меню
        const currentPage = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            }
        });
        
        // Обновление вывода range input
        const rangeInputs = document.querySelectorAll('input[type="range"]');
        rangeInputs.forEach(input => {
            input.addEventListener('input', function() {
                this.nextElementSibling.value = this.value + '%';
            });
        });
    });
    </script>
</body>
</html>