// =========================================================
// School Management System - Unified JS (Frontend Ready)
// Modular, Safe, and PHP/MySQL Integration Ready
// =========================================================

// ================
// 1. index.html
// ================
function openPage(page) {
  // Redirect to each dashboard
  window.location.href = page;
}



// ================
// 2. login.html
// ================
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("loginForm");
  if (!form) return;   // Only run on login page

  const role = new URLSearchParams(window.location.search).get("role");
  const roleTitle = document.getElementById("roleTitle");
  const errorMsg = document.getElementById("error");

  if (roleTitle && role) {
    roleTitle.textContent = `${role.charAt(0).toUpperCase() + role.slice(1)} Login`;
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const enteredPassword = document.getElementById("password").value.trim();

    if (!role) {
      errorMsg.textContent = "Error: Role not found. Please go back.";
      return;
    }

    // --- Replace above code with this ---
    const fd = new FormData();
    fd.append('role', role);
    fd.append('password', enteredPassword);

    try {
      const res = await fetch('../backend/login.php', { method: 'POST', body: fd });
      const j = await res.json();

      if (j.success) {
        alert(`Welcome, ${j.role.toUpperCase()}!`);
        window.location.href = `../buttons/${j.role}.html`; 
      } else {
        errorMsg.textContent = j.error || 'Login failed. Please try again.';
      }
    } catch (err) {
      console.error(err);
      errorMsg.textContent = 'Server error. Please try again later.';
    }
  });
});



// ====================
// 3. principal.html
// ====================
document.addEventListener("DOMContentLoaded", () => {
  // --- Update School Overview ---
  const updateBtn = document.getElementById("updateCountsBtn");
  if (updateBtn) {
    updateBtn.addEventListener("click", () => {
      const teacherInput = document.getElementById("teachersInput").value;
      const studentInput = document.getElementById("studentsInput").value;

      if (teacherInput) document.getElementById("teacherCount").innerText = teacherInput;
      if (studentInput) document.getElementById("studentCount").innerText = studentInput;

      document.getElementById("teachersInput").value = "";
      document.getElementById("studentsInput").value = "";

      alert("School data updated successfully!");
      // Save to DB via PHP API call here
    });
  }

  // --- Post Notice ---
  const noticeForm = document.getElementById("noticeForm");
  if (noticeForm) {
    noticeForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const title = document.getElementById("noticeTitle").value.trim();
      const desc = document.getElementById("noticeDesc").value.trim();
      const target = document.getElementById("noticeFor").value;
      const date = new Date().toLocaleDateString();

      if (!title || !desc || !target) {
        alert("Please fill all fields!");
        return;
      }

      const tableBody = document.querySelector("#noticeTable tbody");
      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${date}</td>
        <td>${title}</td>
        <td>${target}</td>
        <td>${desc}</td>
      `;
      tableBody.appendChild(row);

      const noticeCount = document.getElementById("noticeCount");
      if (noticeCount) noticeCount.innerText = parseInt(noticeCount.innerText) + 1;

      noticeForm.reset();

      // Save notice to MySQL via PHP
    });
  }
});



// ====================
// 4. teacher.html
// ====================
document.addEventListener("DOMContentLoaded", () => {
  // --- Attendance Upload ---
  const attendanceForm = document.getElementById("attendanceForm");
  if (attendanceForm) {
    attendanceForm.addEventListener("submit", (e) => {
      e.preventDefault();
      document.getElementById("attendanceMsg").innerText = "✅ Attendance uploaded successfully!";
      attendanceForm.reset();
      // Send attendance to backend via PHP
    });
  }

  // --- Assignment Upload ---
  const assignmentForm = document.getElementById("assignmentForm");
  if (assignmentForm && document.getElementById("assignmentsTable")) {
    assignmentForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const title = document.getElementById("assignmentTitle").value.trim();
      const desc = document.getElementById("assignmentDesc").value.trim();
      const due = document.getElementById("dueDate").value.trim();

      const table = document.getElementById("assignmentsTable");
      const newRow = table.insertRow();
      newRow.innerHTML = `<td>${title}</td><td>${due}</td><td>${desc}</td>`;

      document.getElementById("assignmentMsg").innerText = "✅ Assignment uploaded successfully!";
      assignmentForm.reset();

      // Send assignment data + file to backend via PHP
    });
  }
});



// ====================
// 5. student.html
// ====================
document.addEventListener("DOMContentLoaded", () => {
  const uploadForm = document.getElementById("assignmentForm");
  if (uploadForm) {
    uploadForm.addEventListener("submit", (e) => {
      e.preventDefault();

      const file = document.getElementById("assignmentFile").files[0];
      const desc = document.getElementById("assignmentDesc").value.trim();
      const msg = document.getElementById("uploadMsg");

      if (file && desc) {
        msg.textContent = `✅ "${file.name}" uploaded successfully with description: "${desc}"`;
        msg.style.color = "#00ff88";
      } else {
        msg.textContent = "❌ Please fill description and select a file before uploading.";
        msg.style.color = "red";
      }

      // Upload file + desc to backend via PHP
    });
  }
});



// ====================
// 6. clerk.html
// ====================
document.addEventListener("DOMContentLoaded", () => {
  const studentForm = document.getElementById("studentForm");
  if (studentForm) {
    studentForm.addEventListener("submit", (e) => {
      e.preventDefault();

      const name = document.getElementById("studentName").value.trim();
      const rollNo = document.getElementById("rollNo").value.trim();
      const address = document.getElementById("address").value.trim();
      const email = document.getElementById("email").value.trim();
      const contact = document.getElementById("contact").value.trim();
      const msg = document.getElementById("msg");
      const tableBody = document.querySelector("#recordsTable tbody");

      if (name && rollNo && address && email && contact) {
        const newRow = document.createElement("tr");
        newRow.innerHTML = `
          <td>${name}</td>
          <td>${rollNo}</td>
          <td>${address}</td>
          <td>${email}</td>
          <td>${contact}</td>
        `;
        tableBody.appendChild(newRow);

        msg.textContent = "✅ Student record added successfully!";
        msg.style.color = "#00ff88";
        studentForm.reset();

        // Send data to PHP API for saving in MySQL
      } else {
        msg.textContent = "❌ Please fill all fields before adding record.";
        msg.style.color = "red";
      }
    });
  }
});

