jQuery(document).ready(function($) {
    // Проверяем, работает ли jQuery
    console.log('jQuery is loaded:', typeof $);

    // Обработка клика на ссылки пагинации
    $(document).on('click', '.woocommerce-pagination a', function(e) {
        e.preventDefault(); // Отменяем стандартное поведение ссылки

        var link = $(this).attr('href');
        console.log('Pagination link clicked:', link); // Печатаем в консоль

        // Если необходимо перезагрузить страницу
        window.location.href = link;
    });
});