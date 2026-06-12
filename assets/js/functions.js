function deleteConfirm(type) {
    const modalDeleteContact = document.getElementById("confirmationDiv");
    const modalModifContact = document.getElementById("modificationsDiv");
    if (type === "annuler") {
        modalDeleteContact.style.display = "none";
        modalModifContact.style.display = "none";
    } else if (type === "supprimer") {
        modalDeleteContact.style.display = "flex";
        modalModifContact.style.display = "none";
    } else if (type === "modifier") {
        modalDeleteContact.style.display = "none";
        modalModifContact.style.display = "flex";
    }
}

function search() {
    const offElement = document.getElementById("siAucun");
    let input = document.getElementById('inputSearchbar').value;
    input = input.toLowerCase();
    let x = document.getElementsByClassName('ContactDIV');
    let isAvailable = false;
    
    for (let i = 0; i < x.length; i++) {
        if (!x[i].innerHTML.toLowerCase().includes(input)) {
            x[i].style.display = "none";
        } else {
            x[i].style.display = "flex";
            isAvailable = true;
        }
    }

    if (isAvailable) {
        offElement.style.display = "none";
    } else {
        offElement.style.display = "flex";
    }
}