console.log("tasks.js loaded");

const modal = document.getElementById("task-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");
const searchInput = document.getElementById("search");

let searchController = null;
let searchTimeoutId = null;

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");

    try {
        const response = await fetch(`/tasks/${id}/delete`, {
            headers: {
                Accept: "text/html",
                "X-Requested-With": "XMLHttpRequest",
            },
        });

        if (!response.ok) {
            throw new Error("Could not load content");
        }

        modalBody.innerHTML = await response.text();
    } catch {
        modalBody.innerHTML = "<p>Failed to load content</p>";
    }
}

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`/tasks/${id}`, {
            method: "DELETE",
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": token,
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        document
            .querySelector(`tbody button[data-id="${id}"]`)
            ?.closest("tr")
            ?.remove();

        modal.classList.remove("open");
    } catch (error) {
        console.error(error);
        alert("Could not delete the task. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

document.addEventListener("click", (event) => {
    if (
        event.target.closest(".modal-close, [data-modal-close]") ||
        event.target === modal
    ) {
        modal.classList.remove("open");
    }
});

async function searchTaskRequest() {
    if (searchController) {
        searchController.abort();
    }

    searchController = new AbortController();
    const params = new URLSearchParams({ search: searchInput.value });

    try {
        const response = await fetch(`/tasks?${params}`, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            signal: searchController.signal,
        });

        if (!response.ok) {
            throw new Error(`Server responded with ${response.status}`);
        }

        renderTable(await response.json());
    } catch (error) {
        if (error.name !== "AbortError") {
            console.error("Task search failed");
        }
    }
}

function escapeHtml(value) {
    const element = document.createElement("span");
    element.textContent = value;
    return element.innerHTML;
}

function renderTable(tasks) {
    const tbody = document.querySelector("table tbody");
    const canManage = document.querySelector(".card").dataset.canManage === "true";
    tbody.innerHTML = "";

    if (tasks.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <h3>No tasks found</h3>
                        <p>Try a different search term.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    tasks.forEach((task) => {
        const status = escapeHtml(task.status.replaceAll("_", " "));
        const dueDate = task.due_date
            ? new Date(`${task.due_date}T00:00:00`).toLocaleDateString("en-US", {
                month: "short",
                day: "2-digit",
                year: "numeric",
            })
            : "Not set";

        tbody.insertAdjacentHTML("beforeend", `
            <tr>
                <td><strong>${escapeHtml(task.title)}</strong></td>
                <td>
                    <span class="badge badge-${escapeHtml(task.status)}">
                        ${status.charAt(0).toUpperCase()}${status.slice(1)}
                    </span>
                </td>
                <td>${escapeHtml(dueDate)}</td>
                <td>
                    <div class="actions">
                        <a href="/tasks/${task.id}" class="btn btn-outline">View</a>
                        ${canManage ? `
                            <a href="/tasks/${task.id}/edit" class="btn btn-secondary">Edit</a>
                            <button type="button"
                                class="btn btn-danger"
                                data-id="${task.id}"
                                onclick="openDeleteModal(this)">
                                Delete
                            </button>
                        ` : ""}
                    </div>
                </td>
            </tr>
        `);
    });
}

searchInput.addEventListener("input", () => {
    clearTimeout(searchTimeoutId);
    searchTimeoutId = setTimeout(searchTaskRequest, 300);
});
