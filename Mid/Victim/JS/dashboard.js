
"use strict";

const STORAGE_KEY = "sahayata_demo_requests";

function getRequests() {
    try {
        const data = localStorage.getItem(STORAGE_KEY);
        const requests = JSON.parse(data || "[]");

        return Array.isArray(requests) ? requests : [];
    } catch (error) {
        return [];
    }
}

function saveRequests(requests) {
    try {
        localStorage.setItem(
            STORAGE_KEY,
            JSON.stringify(requests)
        );

        return true;
    } catch (error) {
        alert("Unable to save demo requests in this browser.");
        return false;
    }
}

function setText(id, value) {
    const element = document.getElementById(id);

    if (element) {
        element.textContent = value;
    }
}

function updateStatistics() {
    const requests = getRequests();

    setText("total-requests", requests.length);

    setText(
        "pending-requests",
        requests.filter(
            request => request.status === "Pending"
        ).length
    );

    setText(
        "progress-requests",
        requests.filter(
            request => request.status === "In Progress"
        ).length
    );

    setText(
        "completed-requests",
        requests.filter(
            request => request.status === "Completed"
        ).length
    );
}

function createCell(row, value, className = "") {
    const cell = document.createElement("td");

    cell.textContent = value;

    if (className) {
        cell.className = className;
    }

    row.appendChild(cell);
}

function createStatusCell(row, status) {
    const cell = document.createElement("td");
    const badge = document.createElement("span");

    badge.textContent = status;
    badge.classList.add("status-badge");

    if (status === "Pending") {
        badge.classList.add("pending");
    } else if (status === "In Progress") {
        badge.classList.add("in-progress");
    } else if (status === "Completed") {
        badge.classList.add("completed");
    }

    cell.appendChild(badge);
    row.appendChild(cell);
}

function showEmptyTable(tableBody, columnCount, message) {
    const row = document.createElement("tr");
    const cell = document.createElement("td");

    cell.colSpan = columnCount;
    cell.className = "empty-message";
    cell.textContent = message;

    row.appendChild(cell);
    tableBody.appendChild(row);
}

function renderRequests(tableBody, requests, showDate) {
    if (!tableBody) {
        return;
    }

    tableBody.replaceChildren();

    if (requests.length === 0) {
        showEmptyTable(
            tableBody,
            showDate ? 6 : 5,
            "No assistance requests found."
        );

        return;
    }

    requests.forEach(function (request) {
        const row = document.createElement("tr");

        createCell(row, request.id);

        if (showDate) {
            createCell(row, request.date);
        }

        createCell(row, request.disaster);
        createCell(row, request.assistance);

        createCell(
            row,
            request.priority,
            "priority-" + request.priority.toLowerCase()
        );

        createStatusCell(row, request.status);

        tableBody.appendChild(row);
    });
}

function renderRecentRequests() {
    const tableBody = document.getElementById(
        "recent-requests"
    );

    const requests = getRequests().slice(0, 5);

    renderRequests(tableBody, requests, false);
}

function renderAllRequests() {
    const tableBody = document.getElementById(
        "all-requests"
    );

    if (!tableBody) {
        return;
    }

    const searchInput = document.getElementById(
        "request-search"
    );

    const statusFilter = document.getElementById(
        "status-filter"
    );

    const searchValue = searchInput.value
        .trim()
        .toLowerCase();

    const selectedStatus = statusFilter.value;

    const requests = getRequests().filter(
        function (request) {
            const matchesSearch =
                request.id.toLowerCase().includes(searchValue) ||
                request.disaster.toLowerCase().includes(searchValue) ||
                request.assistance.toLowerCase().includes(searchValue);

            const matchesStatus =
                selectedStatus === "All" ||
                request.status === selectedStatus;

            return matchesSearch && matchesStatus;
        }
    );

    renderRequests(tableBody, requests, true);
}

const helpRequestForm = document.getElementById(
    "help-request-form"
);

if (helpRequestForm) {
    helpRequestForm.addEventListener(
        "submit",
        function (event) {
            event.preventDefault();

            const disaster = document.getElementById(
                "disaster-type"
            ).value;

            const assistance = document.getElementById(
                "assistance-type"
            ).value;

            const priority = document.getElementById(
                "priority"
            ).value;

            const affectedPeople = Number(
                document.getElementById(
                    "affected-people"
                ).value
            );

            const district = document.getElementById(
                "district"
            ).value.trim();

            const upazila = document.getElementById(
                "upazila"
            ).value.trim();

            const location = document.getElementById(
                "location"
            ).value.trim();

            const description = document.getElementById(
                "request-description"
            ).value.trim();

            if (!disaster || !assistance || !priority) {
                alert("Please complete all required selections.");
                return;
            }

            if (
                !Number.isInteger(affectedPeople) ||
                affectedPeople < 1 ||
                affectedPeople > 10000
            ) {
                alert("Please enter a valid number of affected people.");
                return;
            }

            if (
                district.length < 2 ||
                upazila.length < 2 ||
                location.length < 5
            ) {
                alert("Please provide valid location information.");
                return;
            }

            if (description.length < 10) {
                alert("Please provide a more detailed description.");
                return;
            }

            const request = {
                id: "REQ-" + Date.now(),
                date: new Date().toLocaleDateString("en-GB"),
                disaster: disaster,
                assistance: assistance,
                priority: priority,
                affectedPeople: affectedPeople,
                status: "Pending"
            };

            const requests = getRequests();

            requests.unshift(request);

            if (!saveRequests(requests)) {
                return;
            }

            helpRequestForm.reset();

            alert("Demo help request saved successfully.");

            window.location.href = "relief-monitoring.html";
        }
    );
}

const requestSearch = document.getElementById(
    "request-search"
);

const statusFilter = document.getElementById(
    "status-filter"
);

if (requestSearch) {
    requestSearch.addEventListener(
        "input",
        renderAllRequests
    );
}

if (statusFilter) {
    statusFilter.addEventListener(
        "change",
        renderAllRequests
    );
}

const profileForm = document.getElementById(
    "profile-form"
);

if (profileForm) {
    profileForm.addEventListener(
        "submit",
        function (event) {
            event.preventDefault();

            const name = document.getElementById(
                "profile-name"
            ).value.trim();

            const age = Number(
                document.getElementById(
                    "profile-age"
                ).value
            );

            const dob = document.getElementById(
                "profile-dob"
            ).value;

            const phone = document.getElementById(
                "profile-phone"
            ).value.trim();

            const address = document.getElementById(
                "profile-address"
            ).value.trim();

            const phonePattern =
                /^(?:\+880|880|0)1[3-9]\d{8}$/;

            if (
                name.length < 2 ||
                !/^[\p{L}\p{M}\s.'-]+$/u.test(name)
            ) {
                alert("Please enter a valid full name.");
                return;
            }

            if (
                !Number.isInteger(age) ||
                age < 1 ||
                age > 120
            ) {
                alert("Please enter a valid age.");
                return;
            }

            const parts = dob.split("-").map(Number);

            const birthDate = new Date(
                parts[0],
                parts[1] - 1,
                parts[2]
            );

            const today = new Date();

            if (
                !dob ||
                Number.isNaN(birthDate.getTime()) ||
                birthDate > today
            ) {
                alert("Please enter a valid Date of Birth.");
                return;
            }

            let actualAge =
                today.getFullYear() -
                birthDate.getFullYear();

            const monthDifference =
                today.getMonth() -
                birthDate.getMonth();

            if (
                monthDifference < 0 ||
                (
                    monthDifference === 0 &&
                    today.getDate() < birthDate.getDate()
                )
            ) {
                actualAge--;
            }

            if (age !== actualAge) {
                alert("Age does not match Date of Birth.");
                return;
            }

            if (!phonePattern.test(phone)) {
                alert("Please enter a valid Bangladesh phone number.");
                return;
            }

            if (address.length < 5) {
                alert("Please enter a valid address.");
                return;
            }

            setText("profile-display-name", name);

            const avatar = document.querySelector(
                ".profile-avatar"
            );

            if (avatar) {
                avatar.textContent = name.charAt(0).toUpperCase();
            }

            alert(
                "Demo profile updated on this page. Database integration is pending."
            );
        }
    );
}

updateStatistics();
renderRecentRequests();
renderAllRequests();
