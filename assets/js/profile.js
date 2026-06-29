// 1. Get the information from the URL (the link)
const params = new URLSearchParams(window.location.search);

// 2. Find the elements on the page
const nameElement = document.getElementById('profName');
const roleElement = document.getElementById('profRole');
const picElement = document.querySelector('.large-avatar');

// 3. Update the page with the data from the link
// If no data is found, it will keep the default "Sarah Mitchell"
if (params.has('name')) {
    nameElement.innerText = params.get('name');
}
if (params.has('role')) {
    roleElement.innerText = params.get('role');
}
if (params.has('img')) {
    picElement.src = params.get('img');
}

// 4. Simple Tab Switching Logic
const tabs = document.querySelectorAll('.tab');
tabs.forEach(tab => {
    tab.addEventListener('click', (e) => {
        e.preventDefault();
        // Remove active class from all tabs
        tabs.forEach(t => t.classList.remove('active'));
        // Add active class to clicked tab
        tab.classList.add('active');
        console.log("Switched to tab: " + tab.innerText);
    });
});