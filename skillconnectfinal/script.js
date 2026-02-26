// Page Navigation
function showPage(pageId) {
  // Hide all pages
  const pages = document.querySelectorAll(".page");
  pages.forEach((page) => {
    page.style.display = "none";
  });

  // Show the selected page
  const selectedPage = document.getElementById(pageId + "-page");
  if (selectedPage) {
    selectedPage.style.display = "block";
  }

  // Scroll to top
  window.scrollTo(0, 0);
}

// Login Functions
function handleTeacherLogin(event) {
  event.preventDefault();
  // In a real application, this would authenticate with the backend
  alert("Teacher login successful!");
  window.location.href = "teacherDashboard.html";
}

function handleTeacherSignup(event) {
  event.preventDefault();
  // In a real application, this would register the teacher with the backend
  alert(
    "Teacher registration successful! Your account is pending verification."
  );
  window.location.href = "teacherLoginPage.html";
}

function handleStudentLogin(event) {
  event.preventDefault();
  // In a real application, this would authenticate with the backend
  alert("Student login successful!");
  window.location.href = "studentDashboard.html";
}

function handleStudentSignup(event) {
  event.preventDefault();
  // In a real application, this would register the student with the backend
  alert("Student registration successful!");
  window.location.href = "studentLoginPage.html";
}

function handleAddCourse(event) {
  event.preventDefault();
  // In a real application, this would add the course to the backend
  alert("Course created successfully!");
  window.location.href = "teacherDashboard.html";
}

function logout() {
  // In a real application, this would clear the session
  alert("You have been logged out.");
  window.location.href = "project.html";
}

// Tab Switching
function switchTab(tabId) {
  // Remove active class from all tabs and contents
  const tabs = document.querySelectorAll(".notes-tab");
  const contents = document.querySelectorAll(".tab-content");

  tabs.forEach((tab) => {
    tab.classList.remove("active");
  });

  contents.forEach((content) => {
    content.classList.remove("active");
  });

  // Add active class to selected tab and content
  event.target.classList.add("active");
  document.getElementById(tabId).classList.add("active");
}

// Quiz Option Selection
function selectOption(element) {
  // Remove selected class from all options
  const options = document.querySelectorAll(".quiz-option");
  options.forEach((option) => {
    option.classList.remove("selected");
  });

  // Add selected class to clicked option
  element.classList.add("selected");

  // Check the radio button
  const radioButton = element.querySelector('input[type="radio"]');
  if (radioButton) {
    radioButton.checked = true;
  }
}

// Show Chat Widget
function showChatWidget() {
  // In a real application, this would open a chat widget
  alert("Chat widget would open here");
}

// Initialize Charts (placeholder)
document.addEventListener("DOMContentLoaded", function () {
  // In a real application, you would initialize charts here
  // For example, using Chart.js or another charting library
  console.log("Application initialized");
});
