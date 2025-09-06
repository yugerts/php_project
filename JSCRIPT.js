let users = []; // store registered accounts
let currentUser = null;

function showRegister() {
  document.getElementById('loginPage').style.display = 'none';
  document.getElementById('registerPage').style.display = 'flex';
}

function showLogin() {
  document.getElementById('registerPage').style.display = 'none';
  document.getElementById('loginPage').style.display = 'flex';
}

function register() {
  const lrn = document.getElementById("regLRN").value;
  const studentFname = document.getElementById("studentFname").value;
  const studentMname = document.getElementById("studentMname").value;
  const studentLname = document.getElementById("studentLname").value;

  const parentFname = document.getElementById("parentFname").value;
  const parentMname = document.getElementById("parentMname").value;
  const parentLname = document.getElementById("parentLname").value;
  const parentContact = document.getElementById("parentContact").value;

  const password = document.getElementById("regPassword").value;

  if (!lrn || !studentFname || !studentLname || !parentFname || !parentLname || !parentContact || !password) {
    alert("Please fill out all required fields.");
    return;
  }

  const newUser = {
    lrn,
    password,
    student: {
      fname: studentFname,
      mname: studentMname,
      lname: studentLname
    },
    parent: {
      fname: parentFname,
      mname: parentMname,
      lname: parentLname,
      contact: parentContact
    }
  };

  users.push(newUser);
  alert("Account successfully created! Please login.");
  showLogin();
}

function login() {
  const lrn = document.getElementById("loginLRN").value;
  const password = document.getElementById("loginPassword").value;

  const found = users.find(u => u.lrn === lrn && u.password === password);

  if (!found) {
    alert("Invalid LRN or password.");
    return;
  }

  currentUser = found;
  document.getElementById('loginPage').style.display = 'none';
  document.getElementById('dashboardPage').style.display = 'flex';
}

function logout() {
  currentUser = null;
  document.getElementById('dashboardPage').style.display = 'none';
  document.getElementById('loginPage').style.display = 'flex';
}

function scanQR() {
  if (!currentUser) {
    alert("No user logged in.");
    return;
  }

  const student = currentUser.student;

  document.getElementById('studentInfo').innerHTML = `
    <div class="card">
      <h3>Scanned Student</h3>
      <p><b>LRN:</b> ${currentUser.lrn}</p>
      <p><b>Name:</b> ${student.fname} ${student.mname} ${student.lname}</p>
      <h4>Parent:</h4>
      <p>${currentUser.parent.fname} ${currentUser.parent.mname} ${currentUser.parent.lname}</p>
      <p><b>Contact:</b> ${currentUser.parent.contact}</p>
    </div>
  `;

  // Notification
  const notif = document.createElement("div");
  notif.classList.add("notification");
  notif.innerText = `Emergency dismissal triggered for ${student.fname} ${student.lname}`;
  document.getElementById("notifications").prepend(notif);
}
