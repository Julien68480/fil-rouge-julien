const reponse = await fetch("https://filrouge.uha4point0.fr/V2/shop/commandes");
const commande = await reponse.json();
const listeCommande = document.createElement("ul");

for (let i = 0; i < commande.length; i++) {
  const com = commande[i];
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

  const main = document.querySelector("main");

  main.appendChild(listeCommande);
  listeCommande.appendChild(client);
  listeCommande.appendChild(datecommande);
  listeCommande.appendChild(dateDeLivraison);
  listeCommande.appendChild(payement);
  listeCommande.appendChild(enseigne);
}
console.log(commande[0].client);

// for (let i = 0; i < commande.length; i++) {
// if (commande[i].client === 1){
//       const com = commande[i];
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

//     const main = document.querySelector("main");

//   main.appendChild(listeCommande);
//   listeCommande.appendChild(client);
//   listeCommande.appendChild(datecommande);
//   listeCommande.appendChild(dateDeLivraison);
//   listeCommande.appendChild(payement);
//   listeCommande.appendChild(enseigne);

// }
// }

//     if (commande.client === 1) {
//         // alors j'affiche les commandes du client 1
//     } else {
//         // sinon je n'affiche rien
//     }
// });
