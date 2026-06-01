const employee_details = document.getElementById("employee-details")
const clear_panel_btn = document.getElementById("clear-panel-btn");

clear_panel_btn.addEventListener("click", () => {
    employee_details.innerHTML = `
    <img src="./assets/icon.svg" height="80px">
    <h3>Search an Employee</h3> 
    <small>Enter an employee username to view their details and payroll information.</small>
    `;
});

const searchInput = document.getElementById("search-input");
const viewDetailsBtn = document.getElementById("view-details-btn");

viewDetailsBtn.addEventListener("click", () => {
    const employee = employees.find(emp =>
        emp.name.toLowerCase() === searchInput.value.toLowerCase()
    );

    const role = employee.role.toLowerCase();

    let payrollDetails, accessLogs, cards;

    if (role === "hr") {
        payrollDetails = "";
        accessLogs = `
        <div class="access-logs card red-card">
            <h3>Limited HR Dashboard Access</h3>
        </div>
    `;
        cards = ``;

    } else if (role === "intern") {
        payrollDetails = "";
        accessLogs = `
        <div class="access-logs card red-card">
            <h3>Training Dashboard Access Only</h3>
        </div>
    `;
        cards = `
        <div class="cards">
            <div class="card">
                <small>Internship Duration</small>
                <h3>${employee.duration}</h3>
            </div>
            <div class="card">
                <small>Assigned Mentor</small>
                <h3>${employee.mentorship}</h3>
            </div>
            <div class="card">
                <small>Progress</small>
                <h3>${employee.progress}</h3>
            </div>
        </div>
    `;

    } else {
        payrollDetails = `
        <div class="card">
            <h3>Payroll Details</h3>
            <ul id="payroll-details">
                <li><strong>Salary:</strong>₹${employee.salary}</li>
                <li><strong>Bonuses:</strong>₹${employee.bonus}</li>
                <li><strong>Tax:</strong> ₹${employee.tax}</li>
                <li><strong>Net Pay:</strong> <span class="net-pay">₹${employee.salary + employee.bonus - employee.tax}</span></li>
            </ul>
        </div>
    `;
        accessLogs = `
        <div class="access-logs card green-card">
            <h3>Full Admin Access Granted</h3>
        </div>
    `;
        cards = `
        <div class="cards">
            <div class="card">
                <small>Experience</small>
                <h3>${employee.experience}</h3>
            </div>
            <div class="card">
                <small>Performance</small>
                <h3>${employee.performance}</h3>
            </div>
            <div class="card">
                <small>Performance</small>
                <h3>${employee.performance}</h3>
            </div>
        </div>
    `;
    }
    employee_details.innerHTML =
        `
    <div class="employee-details-card">
        <div class="employee">
            <div id="employee-info" class="flex">
                <img id="pfp" src="${employee.pfp}" alt="${employee.name}">
                <div>
                    <h2>${employee.name}</h2>
                    <div class="pills">
                    <span class="pill">${employee.role}</span>
                    <span class="pill">${employee.workplace}</span>
                    </div>
                </div>
            </div>
            <div class="badge">${employee.access}</div>
        </div>

        ${cards}
        ${accessLogs}
        ${payrollDetails}
    </div>
    `
});