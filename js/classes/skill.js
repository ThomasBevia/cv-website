import { Categorie } from "./categorie.js";

export class Skill {
    constructor(nom, desc, percent, categorie) {
        this.nom = nom;
        this.desc = desc;
        this.percent = percent;
        this.categorie = categorie;
    }
}