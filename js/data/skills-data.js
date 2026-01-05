import { Categorie } from '../classes/categorie.js';
import { Skill } from '../classes/skill.js';

export const cats = {
    frontend: new Categorie("Intégration / front-end"),
    backend: new Categorie("Back-end"),
    database: new Categorie("Bases de données"),
    cms: new Categorie("CMS (Content Management System)")
};

export const skills = [
    new Skill("HTML5 / CSS3", "Création de structures sémantiques et styles modernes", 95, cats.frontend),
    new Skill("JavaScript", "Développement d'interactions dynamiques", 85, cats.frontend),
    new Skill("Sass / SCSS", "Préprocesseurs CSS et méthodologies BEM", 90, cats.frontend),
    new Skill("PHP", "Développement backend", 80, cats.backend),
    new Skill("MySQL", "Gestion de bases de données", 75, cats.database),
    new Skill("PrestaShop", "E-commerce", 85, cats.cms)
];