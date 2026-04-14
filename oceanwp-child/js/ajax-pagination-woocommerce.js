$(document).on('click', '.pagination a', function(e) {
    e.preventDefault(); // Отменяем стандартное поведение ссылки
    var link = $(this).attr('href');

    console.log('Pagination link clicked:', link);
    
    // Переходим по ссылке, что вызовет перезагрузку страницы
    window.location.href = link;
});