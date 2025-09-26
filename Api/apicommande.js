const reponse = await fetch("https://filrouge.uha4point0.fr/V2/shop/commandes");
const commande = await reponse.json();

let clients;
document.querySelectorAll(".btn-commande").forEach(function (button) {
  //forEach permet de parcouris toute les classes btn via la class
  button.addEventListener("click", function () {
    // éxécution au click
    let id = this.id;
    // this permet de pointé vers l'objet de l'évenement click donc btn
    const listecommande = document.querySelector(`#listecommande-${id}`);
    listecommande.innerHTML = "";
    // //permet de vidé la balise div listeClient lors du click (évite d'afficher plusieurs fois les commandes)

    //  for (let j = 0; j < id; j++) { reset affichage tout a travailler
    //    let listeClient = document.querySelector(`#listecommande-${j}`);
    //    listeClient.innerHTML = "";
    //  }

    for (let i = 0; i < commande.length; i++) {
      
      const com = commande[i];
      if (com.client == id) {
        const listeCommande = document.createElement("ul");
        listeCommande.classList.add("listeCommande");
        listecommande.appendChild(listeCommande);

        const client = document.createElement("li");
        client.innerText = com.client;
        listeCommande.appendChild(client);

        const datecommande = document.createElement("li");
        datecommande.innerText = com.date;
        listeCommande.appendChild(datecommande);

        const productsCommande="";
        for (let j = 0; j < com.products.length; j++) {
        const products = document.createElement("li");
        products.innerText = com.products[j];
        listeCommande.appendChild(products);
        }
        
        const dateDeLivraison = document.createElement("li");
        dateDeLivraison.innerText = com.dateDeLivraison;
        listeCommande.appendChild(dateDeLivraison);

        const payement = document.createElement("li");
        payement.innerText = com.payement;
        listeCommande.appendChild(payement);

        const enseigne = document.createElement("img");
        enseigne.src = com.enseigne;
        listeCommande.appendChild(enseigne);
      }
    }
  });
});
