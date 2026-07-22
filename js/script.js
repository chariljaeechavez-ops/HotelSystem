// ===============================
// Load Employee Dropdown
// ===============================
fetch("backend/fetch_employee.php")
.then(response => response.json())
.then(data => {

    const dropdown = document.getElementById("employeeDropdown");

    dropdown.innerHTML = '<option value="">Select Employee</option>';

    data.forEach(employee => {

        const option = document.createElement("option");

        option.value = employee.employee_id;
        option.textContent = employee.employee_name;

        dropdown.appendChild(option);

    });

});

// ===============================
// Save Hotel
// ===============================

document.getElementById("hotelForm").addEventListener("submit", function(e){

    e.preventDefault();

    let formData = new FormData(this);

    fetch("backend/create_hotel.php",{

        method:"POST",
        body:formData

    })

    .then(response => response.text())

    .then(data=>{

        alert(data);

        document.getElementById("hotelForm").reset();

    });

});