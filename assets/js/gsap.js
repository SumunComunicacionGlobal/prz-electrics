document.addEventListener('DOMContentLoaded', function () {
    // Registrar el plugin ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // Animar elementos con la clase .animate al entrar en el viewport
    gsap.utils.toArray('main .wp-block-cover__inner-container > * > *, main .is-layout-flow > * > *, .wp-block-separator, main .wp-block-paragraph').forEach(function (element) {
        gsap.from(element, {
            scrollTrigger: {
                trigger: element, // Elemento que activa la animación
                start: 'top 80%', // Inicia cuando el top del elemento está al 80% del viewport
                end: 'bottom 20%', // Termina cuando el bottom del elemento está al 20% del viewport
                toggleActions: 'play none none none', // Reproducir solo una vez
            },
            opacity: 0,
            y: 50,
            duration: 0.3,
            clearProps: 'transform,opacity', // limpia los estilos en línea al acabar
        });
    });


    const elements = document.querySelectorAll('.animated-number');

    if (elements.length > 0) {
        elements.forEach(function (element) {
            const triggerElement = element.closest('.wp-block-group, .wp-block-cover, section, main') || element.parentElement;
            
            gsap.from(element, {
                textContent: 0,
                duration: 2,
                snap: { textContent: 1 },
                scrollTrigger: {
                    trigger: triggerElement,
                    start: 'top center',
                    once: true,
                },
            });
        });
    }

    // Efecto parallax + scale suave para fondo de covers.
    gsap.utils.toArray('.bg-scroll-animated.wp-block-cover').forEach(function (cover) {
        const bgImage = cover.querySelector('.wp-block-cover__image-background');

        if (!bgImage) {
        return;
        }

        gsap.set(bgImage, {
        scale: 1,
        yPercent: -4,
        transformOrigin: '50% 50%',
        willChange: 'transform',
        });

        gsap.to(bgImage, {
        scale: 1.20,
        yPercent: 7,
        ease: 'none',
        scrollTrigger: {
            trigger: cover,
            start: 'top bottom',
            end: 'bottom top',
            scrub: 1.2,
            invalidateOnRefresh: true,
        },
        });
    });


});