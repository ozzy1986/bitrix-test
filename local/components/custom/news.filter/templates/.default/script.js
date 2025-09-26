document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('news-filter-form');
    const resultsContainer = document.getElementById('news-results');
    const resetButton = document.querySelector('.filter-reset');
    
    if (!form || !resultsContainer) return;
    
    // Обработка отправки формы
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        applyFilter();
    });
    
    // Обработка сброса фильтра
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            resetFilter();
        });
    }
    
    // Обработка изменения полей (автоматическое применение фильтра)
    const filterInputs = form.querySelectorAll('input, select');
    filterInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            // Небольшая задержка для лучшего UX
            clearTimeout(window.filterTimeout);
            window.filterTimeout = setTimeout(applyFilter, 300);
        });
        
        input.addEventListener('input', function() {
            // Для текстовых полей применяем фильтр при вводе
            if (input.type === 'text' || input.type === 'number') {
                clearTimeout(window.filterTimeout);
                window.filterTimeout = setTimeout(applyFilter, 500);
            }
        });
    });
    
    function applyFilter() {
        const formData = new FormData(form);
        const params = new URLSearchParams();
        
        // Собираем параметры формы
        for (let [key, value] of formData.entries()) {
            if (value.trim() !== '') {
                params.append(key, value);
            }
        }
        
        // Показываем индикатор загрузки
        showLoading();
        
        // AJAX запрос к отдельному endpoint
        fetch('/test/ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: params.toString()
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.text();
        })
        .then(html => {
            
            // Если ответ содержит только HTML результатов, используем его напрямую
            if (html.trim().startsWith('<div class="news-list">') || 
                html.trim().startsWith('<div class="no-results">')) {
                // Плавная анимация замены контента
                resultsContainer.style.opacity = '0';
                setTimeout(() => {
                    resultsContainer.innerHTML = html;
                    resultsContainer.style.opacity = '1';
                }, 200);
            } else {
                // Пытаемся найти контейнер результатов в полном HTML
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newResults = doc.getElementById('news-results');
                
                if (newResults) {
                    resultsContainer.style.opacity = '0';
                    setTimeout(() => {
                        resultsContainer.innerHTML = newResults.innerHTML;
                        resultsContainer.style.opacity = '1';
                    }, 200);
                } else {
                    showError('Ошибка загрузки данных');
                }
            }
        })
        .catch(error => {
            showError('Ошибка загрузки данных');
        })
        .finally(() => {
            hideLoading();
        });
    }
    
    function resetFilter() {
        // Очищаем все поля формы
        form.reset();
        
        // Применяем фильтр с пустыми значениями
        applyFilter();
    }
    
    function showLoading() {
        resultsContainer.innerHTML = '<div class="loading">Загрузка</div>';
        resultsContainer.style.opacity = '1';
        
        // Блокируем кнопки
        const buttons = form.querySelectorAll('.btn');
        buttons.forEach(btn => btn.disabled = true);
    }
    
    function hideLoading() {
        // Разблокируем кнопки
        const buttons = form.querySelectorAll('.btn');
        buttons.forEach(btn => btn.disabled = false);
    }
    
    function showError(message) {
        resultsContainer.innerHTML = '<div class="no-results"><p>' + message + '</p></div>';
        resultsContainer.style.opacity = '1';
    }
    
    // Инициализация - можно применить фильтр при загрузке страницы
    // applyFilter();
});
