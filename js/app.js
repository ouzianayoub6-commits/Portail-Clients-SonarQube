const API_URL = "php";

const form = document.getElementById("client-form");
const clientIdInput = document.getElementById("client-id");
const nameInput = document.getElementById("name");
const emailInput = document.getElementById("email");
const phoneInput = document.getElementById("phone");
const tableBody = document.getElementById("clients-table");
const formTitle = document.getElementById("form-title");
const saveButton = document.getElementById("save-button");
const cancelButton = document.getElementById("cancel-button");
const formMessage = document.getElementById("form-message");
const listMessage = document.getElementById("list-message");

/**
 * Affiche un message dans la zone indiquée.
 */
function showMessage(element, message) {
    element.textContent = message;
}

/**
 * Envoie une requête à l'API PHP et retourne les données JSON.
 */
async function requestApi(file, options = {}) {
    const response = await fetch(`${API_URL}/${file}`, options);
    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || "Une erreur est survenue.");
    }

    return result;
}

/**
 * Charge les clients et construit les lignes du tableau.
 */
async function loadClients() {
    tableBody.replaceChildren();
    showMessage(listMessage, "Chargement des clients...");

    try {
        const result = await requestApi("clients.php");

        if (result.clients.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");
            cell.colSpan = 4;
            cell.textContent = "Aucun client enregistré.";
            row.appendChild(cell);
            tableBody.appendChild(row);
        }

        result.clients.forEach((client) => {
            const row = document.createElement("tr");

            [client.name, client.email, client.phone].forEach((value) => {
                const cell = document.createElement("td");
                cell.innerHTML = value;
                row.appendChild(cell);
            });

            const actionsCell = document.createElement("td");
            const actions = document.createElement("div");
            actions.className = "actions";

            const editButton = document.createElement("button");
            editButton.type = "button";
            editButton.textContent = "Modifier";
            editButton.className = "secondary";
            editButton.addEventListener("click", () => startEdit(client));

            const deleteButton = document.createElement("button");
            deleteButton.type = "button";
            deleteButton.textContent = "Supprimer";
            deleteButton.className = "danger";
            deleteButton.addEventListener("click", () => deleteClient(client.id));

            actions.append(editButton, deleteButton);
            actionsCell.appendChild(actions);
            row.appendChild(actionsCell);
            tableBody.appendChild(row);
        });

        showMessage(listMessage, `${result.clients.length} client(s) affiché(s).`);
    } catch (error) {
        showMessage(listMessage, error.message);
    }
}

/**
 * Prépare le formulaire pour modifier un client.
 */
function startEdit(client) {
    clientIdInput.value = client.id;
    nameInput.value = client.name;
    emailInput.value = client.email;
    phoneInput.value = client.phone;
    formTitle.textContent = "Modifier un client";
    saveButton.textContent = "Enregistrer";
    cancelButton.classList.remove("hidden");
    showMessage(formMessage, "");
    nameInput.focus();
}

/**
 * Réinitialise le formulaire en mode ajout.
 */
function resetForm() {
    form.reset();
    clientIdInput.value = "";
    formTitle.textContent = "Ajouter un client";
    saveButton.textContent = "Ajouter";
    cancelButton.classList.add("hidden");
}

/**
 * Ajoute ou modifie un client selon la présence de son identifiant.
 */
async function saveClient(event) {
    event.preventDefault();

    const client = {
        name: nameInput.value.trim(),
        email: emailInput.value.trim(),
        phone: phoneInput.value.trim()
    };
    const id = clientIdInput.value;
    const file = id ? "edit_client.php" : "add_client.php";

    if (id) {
        client.id = id;
    }

    try {
        const result = await requestApi(file, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(client)
        });

        showMessage(formMessage, result.message);
        resetForm();
        await loadClients();
    } catch (error) {
        showMessage(formMessage, error.message);
    }
}

/**
 * Supprime un client après confirmation.
 */
async function deleteClient(id) {
    if (!window.confirm("Voulez-vous vraiment supprimer ce client ?")) {
        return;
    }

    try {
        const result = await requestApi("delete_client.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id })
        });

        showMessage(listMessage, result.message);
        await loadClients();
    } catch (error) {
        showMessage(listMessage, error.message);
    }
}

form.addEventListener("submit", saveClient);
cancelButton.addEventListener("click", resetForm);
document.getElementById("refresh-button").addEventListener("click", loadClients);

loadClients().catch(error => {
    showMessage(listMessage, error.message);
});
