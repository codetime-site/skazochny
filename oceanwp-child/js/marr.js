jQuery(document).ready(function($) {
	console.log('Document Ready');
	
	$('.dyn-fadein').addClass("bt_hidden").viewportChecker({
		classToAdd: 'bt_visible animated fadeIn', 
		offset: 50, 
		repeat: false, 
		callbackFunction: function(elem, action){},
		scrollHorizontal: false 
	});
	$('.dyn-down').addClass("bt_hidden").viewportChecker({
		classToAdd: 'bt_visible animated fadeInDown', 
		offset: 50, 
		repeat: false, 
		callbackFunction: function(elem, action){},
		scrollHorizontal: false 
	});
	$('.dyn-up').addClass("bt_hidden").viewportChecker({
		classToAdd: 'bt_visible animated fadeInUp', 
		offset: 50, 
		repeat: false, 
		callbackFunction: function(elem, action){},
		scrollHorizontal: false 
	});




	setInterval(function () {
		$('.star-1').fadeOut(150).delay(2000).fadeIn(300).fadeOut(150).delay(1254);
		$('.star-2').fadeOut(300).fadeIn(120).fadeOut(120).delay(1920);
		$('.star-3').fadeOut(150).delay(1200).fadeIn(300).fadeOut(150).delay(800);
		$('.star-4').fadeOut(700).fadeIn(300).fadeOut(160).delay(1350);
	}, 1);



	
	//аккордион (faq)	
	var acc = document.getElementsByClassName("accordion");
	var i;
	for (i = 0; i < acc.length; i++) {
		acc[i].addEventListener("click", function() {
			/* Toggle between adding and removing the "active" class, to highlight the button that controls the panel */
				this.classList.toggle("active2");
			/* Toggle between hiding and showing the active panel */
				var panel = this.nextElementSibling;
				if (panel.style.display === "block") {
					panel.style.display = "none";
				} else {
					panel.style.display = "block";
				}
		});
	}


		
});	