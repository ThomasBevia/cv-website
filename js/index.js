import { cats, skills } from "./data/skills-data.js";
$(document).ready(()=>{
    const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 1s ease forwards';
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });

        $('.savoir-plus, .retour').on('click', function(){
            var e = $(this).parent().parent();
            e.toggleClass('opened');
        })
        
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        const section2 = document.querySelector('#apropos');
        const heroSection = document.querySelector('#accueil');
        const nav = document.querySelector('nav');
        function updateNav() {
            const heroBottom = heroSection.getBoundingClientRect().bottom;
            if (heroBottom <= 75) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        }

        const debouncedUpdate = _.debounce(updateNav, 10);
        window.addEventListener('load', updateNav);

        window.addEventListener('scroll', debouncedUpdate);

        var containerSkills = $('#competences').find('.splide__list');
        var skillsByCategory = {};
        skills.forEach(function(s){
            var catName = s.categorie.nom;
            if(!skillsByCategory[catName]){
                skillsByCategory[catName] = {
                    'categorie' : s.categorie,
                    'skills' : [],
                };
            }
            skillsByCategory[catName]['skills'].push(s);
        });

        for(const skill in skillsByCategory){
            var contentHTML = `
                    <div class="splide__slide">
                    <h3>${skillsByCategory[skill].categorie.nom}</h3>
                    <div class="skill-cards">`
                    ;
               skillsByCategory[skill].skills.forEach(function(s){
                        contentHTML += `
                        <div class="skill-card">
                            <h3>${s.nom}</h3>
                            <p>${s.desc}</p>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: ${s.percent} %"></div>
                            </div>
                        </div>`
                        ;
               });   
               contentHTML += `</div> </div>`;            
                            
                containerSkills.append(contentHTML);
        }

        var skillsSplide = new Splide( '.splide', {
        type   : 'slide',
        perPage: 1,
        type: 'fade'
        } );
        skillsSplide.mount();


        //////// DARK MODE

        const $html = $('html');
            const $toggle = $('#darkModeToggle');
            const $sunIcon = $('.sun');
            const $moonIcon = $('.moon');

            // Vérifier le thème sauvegardé ou la préférence système
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            // Appliquer le thème initial
            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                setDarkMode();
            }

            // Toggle au clic
            $toggle.on('click', function() {
                if ($html.attr('data-theme') === 'dark') {
                    setLightMode();
                } else {
                    setDarkMode();
                }
            });

            // Fonction pour activer le dark mode
            function setDarkMode() {
                $html.attr('data-theme', 'dark');
                $sunIcon.addClass('hidden');
                $moonIcon.removeClass('hidden');
                localStorage.setItem('theme', 'dark');
            }

            // Fonction pour activer le light mode
            function setLightMode() {
                $html.attr('data-theme', 'light');
                $moonIcon.addClass('hidden');
                $sunIcon.removeClass('hidden');
                localStorage.setItem('theme', 'light');
            }

            // Détecter les changements de préférence système
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem('theme')) {
                    if (e.matches) {
                        setDarkMode();
                    } else {
                        setLightMode();
                    }
                }
            });
})