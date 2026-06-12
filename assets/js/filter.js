const container = document.querySelector('.ContactContainer');
const contacts = Array.from(container.querySelectorAll('.ContactDIV'));
let statement = false;

export function filtre(par) {

    if (par === "nom") {
        contacts.sort((a, b) => {
            const nomA = a.querySelector('span').textContent.toLowerCase();
            const nomB = b.querySelector('span').textContent.toLowerCase();
            return nomA.localeCompare(nomB);
        });
    } else if (par === "date") {
        if (statement === true) {
            contacts.sort((a, b) => {
                const nomA = a.querySelector('span').textContent.toLowerCase();
                const nomB = b.querySelector('span').textContent.toLowerCase();
                return nomA.localeCompare(nomB);
            });
            statement = false;
        } else {
            contacts.sort((a, b) => {
                const parseDate = (str) => {
                    const [day, month, year] = str.split('/');
                    return new Date(`${year}-${month}-${day}`);
                };
                const dateA = parseDate(a.dataset.date);
                const dateB = parseDate(b.dataset.date);
                return dateA - dateB;
            });
            statement = true;
        }
    }

    contacts.forEach(contact => container.appendChild(contact));
}
