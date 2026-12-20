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
    modal.classList.remove("hidden");
    modal.classList.add("flex");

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

        document.querySelector(`.task-card[data-task-id="${id}"]`)?.remove();
        if (document.querySelectorAll(".task-card").length === 0) {
            document.getElementById("task-grid").innerHTML = `
                <div id="empty-state" class="col-span-full rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                    <h2 class="mb-2 text-lg font-semibold text-slate-700">No tasks found</h2>
                    <p>Create your first task to get started.</p>
                </div>`;
        }

        modal.classList.add("hidden");
        modal.classList.remove("flex");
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
        modal.classList.add("hidden");
        modal.classList.remove("flex");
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

        renderTaskCards(await response.json());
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

function renderTaskCards(tasks) {
    const taskGrid = document.getElementById("task-grid");
    const canManage = document.querySelector("[data-can-manage]").dataset.canManage === "true";
    taskGrid.innerHTML = "";

    if (tasks.length === 0) {
        taskGrid.innerHTML = `
            <div id="empty-state" class="col-span-full rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                <h2 class="mb-2 text-lg font-semibold text-slate-700">No tasks found</h2>
                <p>Try a different search term.</p>
            </div>`;
        return;
    }

    tasks.forEach((task) => {
        const status = escapeHtml(task.status.replaceAll("_", " "));
        const statusClasses = {
            pending: "bg-amber-100 text-amber-800",
            in_progress: "bg-blue-100 text-blue-800",
            completed: "bg-green-100 text-green-800",
        }[task.status] ?? "bg-slate-100 text-slate-700";
        const dueDate = task.due_date
            ? new Date(`${task.due_date.slice(0, 10)}T00:00:00`).toLocaleDateString("en-US", {
                month: "short",
                day: "2-digit",
                year: "numeric",
            })
            : "Not set";

        const taskId = escapeHtml(String(task.id));
        taskGrid.insertAdjacentHTML("beforeend", `
            <article class="task-card flex h-full flex-col rounded-lg border border-slate-200 bg-white p-5 shadow-sm" data-task-id="${taskId}">
                <h2 class="mb-2 text-lg font-semibold text-slate-900">${escapeHtml(task.title)}</h2>
                <p class="mb-5 line-clamp-3 min-h-12 text-sm leading-relaxed text-slate-600">
                    ${escapeHtml(task.description || "No description provided.")}
                </p>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 text-sm">
                    <span class="rounded-full px-3 py-1 text-xs font-semibold ${statusClasses}">
                        ${status.charAt(0).toUpperCase()}${status.slice(1)}
                    </span>
                    <span class="text-slate-500">Due: <span class="font-medium text-slate-700">${escapeHtml(dueDate)}</span></span>
                </div>
                <div class="mt-auto flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                    <a href="/tasks/${taskId}" class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">View</a>
                    ${canManage ? `
                        <a href="/tasks/${taskId}/edit" class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                        <button type="button" class="ml-auto cursor-pointer rounded-md bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-100" data-id="${taskId}" onclick="openDeleteModal(this)">Delete</button>
                    ` : ""}
                </div>
            </article>
        `);
    });
}

searchInput.addEventListener("input", () => {
    clearTimeout(searchTimeoutId);
    searchTimeoutId = setTimeout(searchTaskRequest, 300);
});
