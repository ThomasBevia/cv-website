import { Project } from '../classes/project.js';

export const projects = [
    new Project(
        "Écosystèmes E-commerce",
        "Conception de boutiques <b>Prestashop</b> performantes. Optimisation de l'expérience utilisateur (UX) et du tunnel de vente pour maximiser les taux de conversion et la gestion de catalogues complexes.",
        ["HTML", "SCSS", "JS", "PHP"],
        [
            { nom: "Babin nutrition", url: "https://www.babin-nutrition.com/" },
            { nom: "Tout baigne", url: "https://tout-baigne.fr/fr/" },
            { nom: "Acta", url: "https://acta-boardsports.com/fr/" },
            { nom: "Fibranatur", url: "https://fibranatur.fr/" },
            { nom: "Santé sauvage", url: "https://sante-sauvage.com/fr/" }
        ]
    ),
    new Project(
        "Identités Numériques & Vitrines",
        "Développement de sites <b>WordPress</b> sur-mesure alliant esthétique moderne et fluidité de navigation. Focus sur le responsive design et l'administration simplifiée pour les clients.",
        ["HTML", "SCSS", "JS", "PHP"],
        [
            { nom: "AFF Group", url: "https://aff-groupe.com/" },
            { nom: "Hello projets", url: "https://www.helloprojets.fr/" },
            { nom: "Bout du pont de l'Arn", url: "https://www.boutdupontdelarn.fr/" },
            { nom: "Sérénitarn", url: "https://www.serenitarn.fr/" }
        ]
    ),
    new Project(
        "Applications Web Modernes",
        "Développement d'applications interactives et réactives. Utilisation des derniers frameworks pour créer des interfaces riches, modulaires et hautement performantes.",
        ["HTML", "SCSS", "TS", "REACT"]
    ),
    new Project(
        "Architecture d'APIs",
        "Conception de services backend scalables et robustes. Développement d'architectures RESTful modernes pour assurer une communication fluide et sécurisée entre les applications.",
        ["JS", "TS", "NestJS", "Laravel"]
    ),
    new Project(
        "Maintenance & Évolutions",
        "Garant de la pérennité des solutions web. Diagnostic technique, résolution de bugs critiques et déploiement de nouvelles fonctionnalités pour maintenir la performance des sites en production.",
        ["HTML", "SCSS", "JS", "PHP"]
    )
];