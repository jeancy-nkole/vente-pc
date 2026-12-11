// TablesDesProduits.js - Données des produits pour le site RomPaK-PC
// Ce fichier contient un tableau d'objets JavaScript représentant tous les produits disponibles

// Donnees des produits (20 ordinateurs) sous forme de tableau d'objets JavaScript
// Cette structure permet de facilement ajouter, modifier ou filtrer les produits
const produits = [
    // HP (5 produits)
    {
        id: 1,
        nom: "HP Pavilion 15",
        marque: "hp",
        prix: 899,
        image: "images/HP Pavilion 15.jpeg",
        description: "PC portable polyvalent avec processeur Intel i5 et 8GB RAM",
        caracteristiques: ["Intel i5-1135G7", "8GB RAM", "512GB SSD", "15.6\" FHD"]
        // Tableau de caractéristiques pour affichage sous forme de badges
    },
    {
        id: 2,
        nom: "HP Omen 17",
        marque: "hp",
        prix: 1599,
        image: "images/HP Omen 17.jpeg", // Note: nom d'image incohérent
        description: "PC gaming haute performance avec RTX 3060",
        caracteristiques: ["Intel i7-11800H", "16GB RAM", "1TB SSD", "RTX 3060"]
    },
    {
    id: 8,
    nom: "HP ProBook 450 G10",
    marque: "hp",
    prix: 1299,
    image: "images/HP ProBook 450 G10.jpg",
    description: "Ordinateur professionnel polyvalent avec hautes performances",
    caracteristiques: ["Intel Core i7-1355U", "16GB RAM", "512GB SSD", "Ecran 15.6\" FHD"]
    },
    {
        id: 3,
        nom: "HP EliteBook 840",
        marque: "hp",
        prix: 1299,
        image: "images/HP EliteBook 840.jpeg",
        description: "Ultrabook professionnel avec securite avancee",
        caracteristiques: ["Intel i7-1165G7", "16GB RAM", "512GB SSD", "14\" FHD"]
    },
    {
        id: 4,
        nom: "HP Envy x360",
        marque: "hp",
        prix: 1099,
        image: "images/HP Envy x360.jpeg",
        description: "PC convertible avec ecran tactile et stylet",
        caracteristiques: ["AMD Ryzen 7", "12GB RAM", "512GB SSD", "13.3\" Touch"]
    },
    {
        id: 5,
        nom: "HP Victus 16",
        marque: "hp",
        prix: 1199,
        image: "images/HP Victus 16.jpeg",
        description: "PC gaming abordable avec performances solides",
        caracteristiques: ["AMD Ryzen 5", "8GB RAM", "512GB SSD", "GTX 1650"]
    },
    
    // Lenovo (5 produits)
    {
        id: 6,
        nom: "Lenovo ThinkPad X1",
        marque: "lenovo",
        prix: 1499,
        image: "images/Lenovo ThinkPad X1.jpeg",
        description: "L'ultime portable professionnel",
        caracteristiques: ["Intel i7-1165G7", "16GB RAM", "1TB SSD", "14\" 4K"]
    },
    {
        id: 7,
        nom: "Lenovo Legion 5",
        marque: "lenovo",
        prix: 1399,
        image: "images/Lenovo Legion 5.jpeg",
        description: "PC gaming avec refroidissement avance",
        caracteristiques: ["AMD Ryzen 7", "16GB RAM", "1TB SSD", "RTX 3060"]
    },
    {
    id: 9,
    nom: "Lenovo ThinkPad X1 Carbon Gen 11",
    marque: "lenovo",
    prix: 1899,
    image: "images/Lenovo ThinkPad X1 Carbon Gen 11.jpg",
    description: "Ultraportable professionnel premium avec sécurité renforcée",
    caracteristiques: ["Intel Core i7-1365U", "16GB RAM", "1TB SSD", "Ecran 14\" 2.8K OLED"]
    },
    {
        id: 8,
        nom: "Lenovo Yoga 9i",
        marque: "lenovo",
        prix: 1299,
        image: "images/Lenovo Yoga 9i.jpeg",
        description: "PC convertible premium avec son surround",
        caracteristiques: ["Intel i7-1185G7", "12GB RAM", "512GB SSD", "14\" OLED"]
    },
    {
        id: 9,
        nom: "Lenovo IdeaPad 3",
        marque: "lenovo",
        prix: 599,
        image: "images/Lenovo IdeaPad 3.jpeg",
        description: "PC portable economique pour tous les jours",
        caracteristiques: ["AMD Ryzen 5", "8GB RAM", "256GB SSD", "15.6\" HD"]
    },
    {
        id: 10,
        nom: "Lenovo ThinkBook 14",
        marque: "lenovo",
        prix: 899,
        image: "images/Lenovo ThinkBook 14.jpeg",
        description: "Solution professionnelle pour petites entreprises",
        caracteristiques: ["Intel i5-1135G7", "8GB RAM", "512GB SSD", "14\" FHD"]
    },
    
    // Dell (5 produits)
    {
        id: 11,
        nom: "Dell XPS 13",
        marque: "dell",
        prix: 1399,
        image: "images/Dell XPS 13.jpeg",
        description: "Ultrabook premium avec ecran InfinityEdge",
        caracteristiques: ["Intel i7-1195G7", "16GB RAM", "512GB SSD", "13.4\" FHD+"]
    },
    {
        id: 12,
        nom: "Dell Alienware m15",
        marque: "dell",
        prix: 1999,
        image: "images/Dell Alienware m15.jpeg",
        description: "PC gaming extreme avec design Alienware",
        caracteristiques: ["Intel i9-11900H", "32GB RAM", "1TB SSD", "RTX 3070"]
    },
    {
        id: 13,
        nom: "Dell Latitude 7420",
        marque: "dell",
        prix: 1199,
        image: "images/Dell Latitude 7420.jpeg",
        description: "Portable professionnel avec connectivite 5G",
        caracteristiques: ["Intel i7-1185G7", "16GB RAM", "512GB SSD", "14\" FHD"]
    },
    {
        id: 14,
        nom: "Dell Inspiron 15",
        marque: "dell",
        prix: 799,
        image: "images/Dell Inspiron 15.jpeg",
        description: "PC familial avec performances equilibrees",
        caracteristiques: ["Intel i5-1135G7", "8GB RAM", "512GB SSD", "15.6\" FHD"]
    },
    {
        id: 15,
        nom: "Dell G15 Gaming",
        marque: "dell",
        prix: 1099,
        image: "images/Dell G15 Gaming.jpeg",
        description: "PC gaming accessible sans compromis",
        caracteristiques: ["AMD Ryzen 5", "8GB RAM", "512GB SSD", "GTX 3050"]
    },
    
    // MSI (3 produits)
    {
        id: 16,
        nom: "MSI GE76 Raider",
        marque: "msi",
        prix: 2299,
        image: "images/MSI GE76 Raider.jpeg",
        description: "Monstre gaming avec ecran 240Hz",
        caracteristiques: ["Intel i9-11980HK", "32GB RAM", "2TB SSD", "RTX 3080"]
    },
    {
        id: 17,
        nom: "MSI Prestige 14",
        marque: "msi",
        prix: 1499,
        image: "images/MSI Prestige 14.jpeg",
        description: "Portable creatif pour professionnels",
        caracteristiques: ["Intel i7-1195G7", "16GB RAM", "1TB SSD", "14\" 4K"]
    },
    {
        id: 18,
        nom: "MSI Katana GF76",
        marque: "msi",
        prix: 1299,
        image: "images/MSI Katana GF76.jpeg",
        description: "Gaming performant a prix raisonnable",
        caracteristiques: ["Intel i7-11800H", "16GB RAM", "1TB SSD", "RTX 3060"]
    },
    
    // Acer (2 produits)
    {
        id: 19,
        nom: "Acer Predator Helios",
        marque: "acer",
        prix: 1699,
        image: "images/Acer Predator Helios.jpg",
        description: "Force gaming brute avec design agressif",
        caracteristiques: ["Intel i7-11800H", "16GB RAM", "1TB SSD", "RTX 3070"]
    },
    {
        id: 20,
        nom: "Acer Swift 3",
        marque: "acer",
        prix: 699,
        image: "images/Acer Swift 3.jpeg",
        description: "Ultrabook leger et performant",
        caracteristiques: ["AMD Ryzen 7", "8GB RAM", "512GB SSD", "14\" FHD"]
    },
    
    // Toshiba (2 produits)
    {
        id: 21,
        nom: "Toshiba Tecra A50",
        marque: "toshiba",
        prix: 999,
        image: "images/Toshiba Tecra A50.jpeg",
        description: "Solution professionnelle fiable",
        caracteristiques: ["Intel i5-1135G7", "8GB RAM", "512GB SSD", "15.6\" FHD"]
    },
    {
        id: 22,
        nom: "Toshiba Portege X30",
        marque: "toshiba",
        prix: 1399,
        image: "images/Toshiba Portege X30.jpeg",
        description: "Ultra-leger avec autonomie exceptionnelle",
        caracteristiques: ["Intel i7-1165G7", "16GB RAM", "512GB SSD", "13.3\" FHD"]
    },
    
    // Apple (3 produits)
    {
        id: 23,
        nom: "MacBook Pro 14\"",
        marque: "apple",
        prix: 2199,
        image: "images/MacBook Pro 14.jpeg",
        description: "Puissance professionnelle avec chip M1 Pro",
        caracteristiques: ["Apple M1 Pro", "16GB RAM", "512GB SSD", "14\" Liquid Retina"]
    },
    {
        id: 24,
        nom: "MacBook Air M2",
        marque: "apple",
        prix: 1299,
        image: "images/MacBook Air M2.jpeg",
        description: "Legèreté et performance avec chip M2",
        caracteristiques: ["Apple M2", "8GB RAM", "256GB SSD", "13.6\" Retina"]
    },
    {
        id: 25,
        nom: "MacBook Pro 16\"",
        marque: "apple",
        prix: 2799,
        image: "images/MacBook Pro 16.jpeg",
        description: "Station de travail mobile ultime",
        caracteristiques: ["Apple M1 Max", "32GB RAM", "1TB SSD", "16\" Liquid Retina"]
    }
];
// Fin du tableau des produits - 25 produits au total répartis en 7 marques