document.addEventListener("DOMContentLoaded", function () {
	if (document.getElementById("patients-table")) {
		loadPatients()
	}

	const patientId = getPatientIdFromUrl()
	if (document.getElementById("patient-form") && patientId) {
		loadPatient(patientId)
	}

	const patientForm = document.getElementById("patient-form")
	if (patientForm) {
		patientForm.addEventListener("submit", function (e) {
			e.preventDefault()
			savePatient()
		})
	}
})

function getPatientIdFromUrl() {
	const urlParams = new URLSearchParams(window.location.search)
	return urlParams.get("id")
}

function loadPatients() {
	fetch("http://localhost/Day8-AdminLTE/dist/api/pasien.php")
		.then((response) => {
			if (!response.ok) {
				throw new Error(`HTTP error! Status: ${response.status}`)
			}
			return response.json()
		})
		.then((data) => {
			if (data.success) {
				const tableBody = document.getElementById("patients-table-body")
				tableBody.innerHTML = ""

				data.data.forEach((patient) => {
					const firstName = patient.first_name || ""
					const lastName = patient.last_name || ""
					const fullName = `${firstName} ${lastName}`.trim() || "N/A"

					const gender = patient.gender || "N/A"
					const birthDate = patient.birth_date
						? formatDate(patient.birth_date)
						: "N/A"
					const phoneNumber = patient.phone_number || "N/A"

					const row = `
                    <tr>
                        <td>${patient.id || "N/A"}</td>
                        <td>${fullName}</td>
                        <td>${gender}</td>
                        <td>${birthDate}</td>
                        <td>${phoneNumber}</td>
                        <td>
                            <a href="customer-edit.html?id=${
															patient.id
														}" class="btn btn-sm btn-primary">Edit</a>
                            <button class="btn btn-sm btn-danger" onclick="deletePatient(${
															patient.id
														})">Delete</button>
                        </td>
                    </tr>
                `
					tableBody.innerHTML += row
				})
			} else {
				showAlert(
					"error",
					"Failed to load patients: " + (data.message || "Unknown error")
				)
			}
		})
		.catch((error) => {
			console.error("Error:", error)
			showAlert(
				"error",
				"An error occurred while loading patients: " + error.message
			)
		})
}

function loadPatient(id) {
	fetch(`http://localhost/Day8-AdminLTE/dist/api/pasien.php?id=${id}`)
		.then((response) => response.json())
		.then((data) => {
			if (data.success) {
				const patient = data.data

				document.getElementById("patient-id").value = patient.id
				document.getElementById("nama-depan").value =
					patient.nama_depan || patient.first_name || ""
				document.getElementById("nama-belakang").value =
					patient.nama_belakang || patient.last_name || ""
				document.getElementById("gender").value = patient.gender || ""
				document.getElementById("birth-date").value = patient.birth_date || ""
				document.getElementById("phone-number").value =
					patient.phone_number || ""
				document.getElementById("address").value = patient.address || ""
			} else {
				showAlert("error", "Failed to load patient data")
			}
		})
		.catch((error) => {
			console.error("Error:", error)
			showAlert("error", "An error occurred while loading patient data")
		})
}

function savePatient() {
	const patientId = document.getElementById("patient-id").value
	const patientData = {
		first_name: document.getElementById("nama-depan").value,
		last_name: document.getElementById("nama-belakang").value,
		gender: document.getElementById("gender").value,
		birth_date: document.getElementById("birth-date").value,
		phone_number: document.getElementById("phone-number").value,
		address: document.getElementById("address").value,
	}

	const method = patientId ? "PUT" : "POST"
	const url = patientId
		? `http://localhost/Day8-AdminLTE/dist/api/pasien.php?id=${patientId}`
		: "http://localhost/Day8-AdminLTE/dist/api/pasien.php"

	fetch(url, {
		method: method,
		headers: {
			"Content-Type": "application/json",
		},
		body: JSON.stringify(patientData),
	})
		.then((response) => response.json())
		.then((data) => {
			if (data.success) {
				showAlert("success", data.message)
				setTimeout(() => {
					window.location.href = "patients-list.html"
				}, 1500)
			} else {
				showAlert("error", data.message)
			}
		})
		.catch((error) => {
			console.error("Error:", error)
			showAlert("error", "An error occurred while saving patient data")
		})
}

function deletePatient(id) {
	if (confirm("Are you sure you want to delete this patient?")) {
		fetch(`http://localhost/Day8-AdminLTE/dist/api/pasien.php?id=${id}`, {
			method: "DELETE",
		})
			.then((response) => response.json())
			.then((data) => {
				if (data.success) {
					showAlert("success", data.message)
					loadPatients()
				} else {
					showAlert("error", data.message)
				}
			})
			.catch((error) => {
				console.error("Error:", error)
				showAlert("error", "An error occurred while deleting the patient")
			})
	}
}

function formatDate(dateString) {
	if (!dateString) return "N/A"
	try {
		const date = new Date(dateString)
		if (isNaN(date.getTime())) return "Invalid Date"
		return date.toLocaleDateString()
	} catch (error) {
		console.error("Error formatting date:", error)
		return "Invalid Date"
	}
}

function showAlert(type, message) {
	const alertContainer = document.getElementById("alert-container")
	const alertClass = type === "success" ? "alert-success" : "alert-danger"

	alertContainer.innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `

	setTimeout(() => {
		const alert = document.querySelector(".alert")
		if (alert) {
			alert.classList.remove("show")
			setTimeout(() => {
				alertContainer.innerHTML = ""
			}, 300)
		}
	}, 3000)
}
