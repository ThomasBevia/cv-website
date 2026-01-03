<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Votre Nom</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.21/lodash.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet" />
    <script src="./js/index.js"></script>

</head>

<?php 

class Categorie {
    public $nom;

    public function __construct($nom) {
        $this->nom = $nom;
    }
}
class Skill {
    public $nom;
    public $desc;
    public $percent;
    public $cat;

    public function __construct($nom, $desc, $percent, Categorie $cat) {
        $this->nom = $nom;
        $this->desc = $desc;
        $this->percent = $percent;
        $this->cat = $cat;
    }
}

$cats = [
    'frontend' => new Categorie("Intégration / front-end"),
    'backend' => new Categorie("Back-end"),
    'database' => new Categorie("Bases de données"),
    'cms' => new Categorie("CMS (Content Management System)")
];

$skills = [
    new Skill("HTML5 / CSS3", "Création de structures sémantiques et styles modernes", 95, $cats['frontend']),
    new Skill("JavaScript", "Développement d'interactions dynamiques", 85, $cats['frontend']),
    new Skill("Sass / SCSS", "Préprocesseurs CSS et méthodologies BEM", 90, $cats['frontend']),
    new Skill("PHP", "Développement backend", 80, $cats['backend']),
    new Skill("MySQL", "Gestion de bases de données", 75, $cats['database']),
    new Skill("PrestaShop", "E-commerce", 85, $cats['cms']),
];

$skillsByCategory = [];
foreach ($skills as $skill) {
    $catNom = $skill->cat->nom;
    if (!isset($skillsByCategory[$catNom])) {
        $skillsByCategory[$catNom] = [
            'categorie' => $skill->cat,
            'skills' => []
        ];
    }
    $skillsByCategory[$catNom]['skills'][] = $skill;
}
?>
<body>
    <nav>
        <div class="relative">
            <ul>
            <li><a href="#accueil">Accueil</a></li>
            <li><a href="#apropos">À propos</a></li>
            <li><a href="#competences">Compétences</a></li>
            <li><a href="#projets">Projets</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <button class="dark-mode-toggle" id="darkModeToggle" aria-label="Toggle dark mode">
            <span class="icon sun">☀️</span>
            <span class="icon moon hidden">🌙</span>
        </button>
        </div>
    </nav>

    <section id="accueil" class="hero">
        <img src="img/banniere.png">
        <div class="hero-content">
            <h1>Yanis BEVIA</h1>
            <p>Intégrateur Web & Développeur Front-End</p>
            <a href="#contact" class="btn">Me Contacter</a>
        </div>
    </section>

    <section id="apropos">
        <div class="container">
            <h2>À Propos</h2>
        <div class="about-content">
            <div class="profile-img">
                <img src="img/yanis.png">
            </div>
            <div>
                <h3 style="font-size: 1.8rem; margin-bottom: 1rem; color: var(--primary);">Bonjour !</h3>
                <p style="font-size: 1.1rem; color: var(--gray); line-height: 1.8;">
                    Je suis un intégrateur web passionné en fin d'études, spécialisé dans la création d'interfaces modernes et responsive. 
                    J'aime transformer des maquettes en expériences web fluides et accessibles.
                </p>
                <p style="font-size: 1.1rem; color: var(--gray); margin-top: 1rem; line-height: 1.8;">
                    Actuellement à la recherche de nouvelles opportunités pour mettre mes compétences au service de projets innovants.
                </p>
            </div>
        </div>
        </div>
    </section>

    <section id="competences" class="">
        <div class="container">
            <h2>Compétences</h2>
            <div class="splide">
                <div class="splide__track">
                    <div class="splide__list">
                        <?php foreach ($skillsByCategory as $c){ ?>
                        <div class="splide__slide">
                            <h3><?= $c['categorie']->nom; ?></h3>
                            <div class="skill-cards">
                            <?php foreach ($c['skills'] as $s){ ?>
                                <div class="skill-card">
                                    <h3><?= $s->nom; ?></h3>
                                    <p><?= $s->desc; ?></p>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: <?= $s->percent; ?>%"></div>
                                    </div>
                                </div>
                            <?php } ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="projets">
        <div class="container">
            <h2>Projets</h2>
        <div class="projects-grid">
            <div class="project-card-container">
                <div class="project-card">
                <div class="card-front card-face">
                        <div class="savoir-plus">
                        <span>En savoir plus</span>
                        </div>
                    <div class="project-img">🛒</div>
                    <div class="project-info">
                        <h3>Sites E-commerce</h3>
                        <p>Création de sites e-commerce <b>Prestashop</b> personnalisés avec intégration de modules, gestion catalogue avancée et tunnel de conversion optimisé.</p>
                        <div class="project-tags">
                            <span class="tag">HTML</span>
                            <span class="tag">SCSS</span>
                            <span class="tag">JS</span>
                            <span class="tag">PHP</span>
                        </div>
                    </div>
                </div>
                <div class="card-back card-face">
                        <div class="retour">
                        <span>Retour</span>
                        </div>
                    <div class="toggle-list">
                        <h3>Mes réalisations ✨</h3>
                        <div class="list-sites">
                            <a href="https://www.babin-nutrition.com/" target="_blank">Babin nutrition</a>
                            <a href="https://tout-baigne.fr/fr/" target="_blank">Tout baigne</a>
                            <a href="https://acta-boardsports.com/fr/" target="_blank">Acta</a>
                            <a href="https://fibranatur.fr/" target="_blank">Fibranatur</a>
                            <a href="https://sante-sauvage.com/fr/" target="_blank">Santé sauvage</a>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <div class="project-card-container">
                <div class="project-card">
                    <div class="card-front card-face">
                        <div class="savoir-plus">
                        <span>En savoir plus</span>
                        </div>
                        <div class="project-img">🌐</div>
                        <div class="project-info">
                            <h3>Sites vitrines</h3>
                            <p>Réalisation de sites vitrines <b>WordPress</b> élégants et fonctionnels, adaptés aux besoins spécifiques de chaque client avec une navigation intuitive.</p>
                            <div class="project-tags">
                                <span class="tag">HTML</span>
                                <span class="tag">SCSS</span>
                                <span class="tag">JS</span>
                                <span class="tag">PHP</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-back card-face">
                            <div class="retour">
                            <span>Retour</span>
                            </div>
                        <div class="toggle-list">
                            <h3>Mes réalisations ✨</h3>
                            <div class="list-sites">
                                <a href="https://aff-groupe.com/" target="_blank">AFF Group</a>
                                <a href="https://www.helloprojets.fr/" target="_blank">Hello projets</a>
                                <a href="https://www.boutdupontdelarn.fr/" target="_blank">Bout du pont de l'Arn</a>
                                <a href="https://www.serenitarn.fr/" target="_blank">Sérénitarn</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="project-card-container">
                <div class="project-card">
                    <div class="card-front card-face">
                        <div class="project-img">🛠️</div>
                        <div class="project-info">
                            <h3>Tickets de maintenance</h3>
                            <p>Réalisation de tickets dans le cadre de l'entretien des sites internets clients</p>
                            <div class="project-tags">
                                <span class="tag">HTML</span>
                                <span class="tag">SCSS</span>
                                <span class="tag">JS</span>
                                <span class="tag">PHP</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
                <h2>Contact</h2>
            <div class="contact-content">
                <p style="font-size: 1.2rem; color: var(--gray); margin-bottom: 2rem;">
                    Intéressé(e) par mon profil ? N'hésitez pas à me contacter !
                </p>
                <div class="contact-links">
                    <a href="mailto:yanisbevia@hotmail.com" class="contact-link">
                        <div class="contact-icon">📧</div>
                        <span>Email</span>
                    </a>
                    <a href="https://www.linkedin.com/in/yanis-bevia-670483201/" target="_blank" class="contact-link">
                        <div class="contact-icon">💼</div>
                        <span>LinkedIn</span>
                    </a>
                    <a href="tel:+33767177293" class="contact-link">
                        <div class="contact-icon">📱</div>
                        <span>Téléphone</span>
                    </a>
                </div>
            </div>
            <footer>
                <p>&copy; 2025 Yanis BEVIA - Tous droits réservés</p>
            </footer>
            </div>
    </section>
</body>
</html>