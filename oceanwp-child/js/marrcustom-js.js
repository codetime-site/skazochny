jQuery(document).ready(function($) {
	//console.log('Document Ready');
	
  
	//goroda
	$('.region-banner__button-more ').on( 'click', 'button', function() {
  		var $this = $(this);
		$('ul#menu-goroda>li:nth-child(1n+11)').show();
  		$(this).hide();
	});	
  
    //
    $(".woocommerce div.product div.summary #single-opt").show();

});

function replaceWhatsAppElement() {
    const whatsappItem = document.querySelector('li.callibri_phone1');
    if (whatsappItem && !whatsappItem.classList.contains('replaced')) {
        const originalLink = whatsappItem.querySelector('a');
        if (originalLink) {
            // Создаем новую чистую ссылку
            const newLink = document.createElement('a');
            newLink.href = 'https://wa.me/79778467059';
            newLink.innerHTML = originalLink.innerHTML;
            newLink.className = originalLink.className;
            
            // Заменяем старую ссылку
            originalLink.parentNode.replaceChild(newLink, originalLink);
            
            // Помечаем как замененный
            whatsappItem.classList.add('replaced');
        }
    }
}

// Агрессивное обновление
function aggressiveUpdate() {
    replaceWhatsAppElement();
    
    // Дополнительно обновляем href на случай если Callibri меняет его
    const links = document.querySelectorAll('li.callibri_phone1 a');
    links.forEach(link => {
        if (link.href !== 'https://wa.me/79778467059') {
            link.href = 'https://wa.me/79778467059';
        }
    });
}

// Запускаем многократно
document.addEventListener('DOMContentLoaded', function() {
    const intervals = [100, 300, 500, 1000, 2000, 5000];
    intervals.forEach(timeout => {
        setTimeout(aggressiveUpdate, timeout);
    });
});