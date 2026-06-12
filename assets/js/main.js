import * as filtrer from './filter.js';

const durableExclusiveContent = document.getElementById("exclusive");
const durableExcluInfContent = document.getElementById("cachePopUP");
const durableERR = document.getElementById("errDIV");
const durableERRdiv = document.getElementById("cachePopUPERR");
const durableAddInfContent = document.getElementById("cachePopUP2");
const durablesearchInfContent = document.getElementById("cachePopUP3");
const nomPersonne = document.getElementById("nompers");
const numeroPersonne = document.getElementById("numpers");
const emailPersonne = document.getElementById("mailpers");
const creePersonne = document.getElementById("createdatpers");
const modifierPersonne = document.getElementById("modifiedatpers");
const inputPersonne = document.getElementById("inputpers");

function changeOccItem(display, elt1, elt2) {
    if (display !== "none") {
        elt1.style.display = display;
        setTimeout(() => {
            elt2.style.display = display;
        }, 220);
    } else {
        elt2.style.animation = "DisappearGeneralcache 0.2s forwards";
        setTimeout(() => {
            elt1.style.display = display;
            elt2.style.animation = "appearGeneralcache 0.2s 0.2s forwards";
            elt2.style.display = display;
        }, 220);
    }
}

window.addEventListener("DOMContentLoaded", () => {
    filtrer.filtre("nom");
    document.getElementById("buttonFilterNAV").addEventListener("click", () => { filtrer.filtre('date') });
    document.getElementById("buttonAddNAV").addEventListener("click", () => {
        changeOccItem("flex", durableExclusiveContent, durableAddInfContent)
    });
    document.getElementById("buttonsearchNAV").addEventListener("click", () => {
        changeOccItem("flex", durableExclusiveContent, durablesearchInfContent)
    });

    document.querySelectorAll(".ContactDIV").forEach(divs => {
        divs.addEventListener("click", () => {
            const nom = divs.dataset.nom;
            const email = divs.dataset.email;
            const tel = divs.dataset.phone;
            changeOccItem("flex", durableExclusiveContent, durableExcluInfContent);

            nomPersonne.innerHTML = nom;
            numeroPersonne.innerHTML = tel;
            emailPersonne.innerHTML = email;
            creePersonne.innerHTML = divs.dataset.date;
            modifierPersonne.innerHTML = divs.dataset.modif;
            inputPersonne.value = email;
            document.getElementById("toModifName").value = nom;
            document.getElementById("toModifPhone").value = tel;
            document.getElementById("toModifEmail").value = email;
            document.getElementById("IdentifItem").value = divs.dataset.id;
            document.getElementById("OldMailItem").value = email;
            
        });
    });
    window.onclick = function(event) {
        if (event.target == durableExclusiveContent) {
            changeOccItem("none", durableExclusiveContent, durableExcluInfContent);
            document.getElementById("confirmationDiv").style.display = "none";
            document.getElementById("modificationsDiv").style.display = "none";
        };
        if (event.target == durableExclusiveContent) { changeOccItem("none", durableExclusiveContent, durableAddInfContent) };
        if (event.target == durableExclusiveContent) { changeOccItem("none", durableExclusiveContent, durablesearchInfContent) };
        if (event.target == durableERR) { changeOccItem("none", durableERR, durableERRdiv) };
    }
});
