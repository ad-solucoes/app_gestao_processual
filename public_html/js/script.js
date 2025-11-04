/****** Gerenciamento do Menu */
const btnMobile = document.getElementById('btn-mobile');

function toggleMenu(event) {
	if (event.type === 'touchstart') event.preventDefault();
	const nav = document.getElementById('nav');
	nav.classList.toggle('active');
	const active = nav.classList.contains('active');
	event.currentTarget.setAttribute('aria-expanded', active);
	if (active) {
		event.currentTarget.setAttribute('aria-label', 'Fechar Menu');
	} else {
		event.currentTarget.setAttribute('aria-label', 'Abrir Menu');
	}
}

btnMobile.addEventListener('click', toggleMenu);
btnMobile.addEventListener('touchstart', toggleMenu);

/***** End Gerenciamento do Menu */

// Identificar o clique no menu
// Verificar o item que foi clicado e fazer referência com o alvo
// Verificar a distância entre o alvo e o topo
// Animar o scroll até o alvo


// Scroll suave para link interno
$('nav a.link-interno').click(function (e) {
	e.preventDefault();

	var id = $(this).attr('href'),
		menuHeight = $('nav').innerHeight(),
		targetOffset = $(id).offset().top - 70;
	$('html, body').animate({
		scrollTop: targetOffset - menuHeight
	}, 500);

	const nav = document.getElementById('nav');
	nav.classList.toggle('active');

	if (nav.classList.contains('active')) {
		toggleMenu('click', 'touchstart');
	}
});

// Debounce do Lodash
debounce = function (func, wait, immediate) {
	var timeout;
	return function () {
		var context = this, args = arguments;
		var later = function () {
			timeout = null;
			if (!immediate) func.apply(context, args);
		};
		var callNow = immediate && !timeout;
		clearTimeout(timeout);
		timeout = setTimeout(later, wait);
		if (callNow) func.apply(context, args);
	};
};

// Animação ao Scroll
(function () {
	var $target = $('.anime'),
		animationClass = 'anime-start',
		offset = $(window).height() * 3 / 4;

	function animeScroll() {
		var documentTop = $(document).scrollTop();

		$target.each(function () {
			var itemTop = $(this).offset().top;
			if (documentTop > itemTop - offset) {
				$(this).addClass(animationClass);
			} else {
				$(this).removeClass(animationClass);
			}
		});
	}

	animeScroll();

	$(document).scroll(debounce(function () {
		animeScroll();
	}, 200));
})();


function typeWriter(elemento, velocidade) {
	const textoArray = elemento.innerHTML.split('');

	$(elemento).addClass('cursor_escrever');

	var velocidade = (typeof velocidade !== 'undefined') ? velocidade : 75;

	elemento.innerHTML = '';
	textoArray.forEach((letra, i) => {
		setTimeout(() => elemento.innerHTML += letra, velocidade * i);
	});

}

  //Se estiver tendo problemas com performance, utilize o FOR loop como abaixo no local do forEach
//   function typeWriter(elemento) {
//     const textoArray = elemento.innerHTML.split('');
//     elemento.innerHTML = '';
//     for(let i = 0; i < textoArray.length; i++) {
//       setTimeout(() => elemento.innerHTML += textoArray[i], 75 * i);
//     }
//   }

//typeWriter(document.querySelector('h1'));
//typeWriter(document.querySelector('.texto-escrever'), 5);

$(document).ready(function(){
    $(window).scroll(function(){
        if ($(this).scrollTop() > 100) {
            $('#back-to-top').fadeIn();
        } else {
            $('#back-to-top').fadeOut();
        }
    });

    $('#back-to-top').click(function(){
        $('html, body').animate({scrollTop : 0},800);
        return false;
    });
});