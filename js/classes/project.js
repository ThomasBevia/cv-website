export class Project {
    constructor(nom, desc, tags, links = []) {
        this.nom = nom;
        this.desc = desc;
        this.tags = tags;
        this.links = links;
    }
}