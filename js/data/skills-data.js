import { Categorie } from '../classes/categorie.js';
import { Skill } from '../classes/skill.js';

export const cats = {
    frontend: new Categorie("Intégration / front-end"),
    backend: new Categorie("Back-end"),
    database: new Categorie("Bases de données"),
    cms: new Categorie("CMS (Content Management System)")
};

export const skills = [
    new Skill("HTML5 / CSS3", "Création de structures sémantiques et mise en page responsive moderne", 95, cats.frontend),
    new Skill("JavaScript", "Développement d'interactions dynamiques et fonctionnalités avancées", 85, cats.frontend),
    new Skill("Sass / SCSS", "Intégration d'interfaces UI fidèles aux maquettes avec préprocesseurs CSS", 90, cats.frontend),
    new Skill("React / Angular", "Développement d'applications web interactives et performantes", 75, cats.frontend),
    new Skill("NestJS", "Conception d'architectures backend scalables et modulaires", 65, cats.backend),
    new Skill("PHP", "Développement de solutions backend robustes et sécurisées", 70, cats.backend),
    new Skill("Laravel", "Création d'applications web avec framework PHP moderne", 80, cats.backend),
    new Skill("MySQL", "Conception et gestion de bases de données relationnelles", 70, cats.database),
    new Skill("MongoDB", "Gestion de bases de données NoSQL orientées documents", 80, cats.database),
    new Skill("PrestaShop", "Développement et personnalisation de sites e-commerce", 70, cats.cms),
    new Skill("WordPress", "Création de sites vitrines sur mesure et optimisés", 90, cats.cms),
];