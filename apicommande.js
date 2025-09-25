const reponse = await fetch("https://filrouge.uha4point0.fr/V2/shop/commandes");
const commande = await reponse.json();
const listeCommande = document.createElement("ul");

// for (let i = 0; i < commande.length; i++) {
//   const com = commande[i];
//   const client = document.createElement("li");
//   client.innerText = com.client;
//   const datecommande = document.createElement("li");
//   datecommande.innerText = com.date;
//   const dateDeLivraison = document.createElement("li");
//   dateDeLivraison.innerText = com.dateDeLivraison;
//   const payement = document.createElement("li");
//   payement.innerText = com.payement;
//   const enseigne = document.createElement("img");
//   enseigne.src = com.enseigne;

//   const main = document.querySelector("main");

//   main.appendChild(listeCommande);
//   listeCommande.appendChild(client);
//   listeCommande.appendChild(datecommande);
//   listeCommande.appendChild(dateDeLivraison);
//   listeCommande.appendChild(payement);
//   listeCommande.appendChild(enseigne);
// }
let clients;
document.querySelectorAll(".btn-commande").forEach(function (button) {
  //forEach permet de parcouris toute les classes btn via la class
  button.addEventListener("click", function () {
    // éxécution au click
    let id = this.id;
    // this permet de pointé vers l'objet de l'évenement click donc btn

    for (let i = 0; i < commande.length; i++) {
      const com = commande[i];
      if (com.client == id) {
        const client = document.createElement("li");
        client.innerText = com.client;
        const datecommande = document.createElement("li");
        datecommande.innerText = com.date;
        const dateDeLivraison = document.createElement("li");
        dateDeLivraison.innerText = com.dateDeLivraison;
        const payement = document.createElement("li");
        payement.innerText = com.payement;
        const enseigne = document.createElement("img");
        enseigne.src = com.enseigne;

        const main = document.querySelector(`div.listeClient${id}`);

        main.appendChild(listeCommande);
        listeCommande.appendChild(client);
        listeCommande.appendChild(datecommande);
        listeCommande.appendChild(dateDeLivraison);
        listeCommande.appendChild(payement);
        listeCommande.appendChild(enseigne);
      } else {
        console.log("zéro");
      }
    }
  });
});
