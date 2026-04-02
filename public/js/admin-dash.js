  const profileBtn = document.getElementById('profileBtn');
  const profileMenu = document.getElementById('profileMenu');
  const menuBtn = document.getElementById('menuBtn');
  const sidebar = document.querySelector('aside');

  profileBtn.addEventListener('click', () => {
    profileMenu.classList.toggle('hidden');
  });

  document.addEventListener('click', (e) => {
    if (!profileBtn.contains(e.target)) {
      profileMenu.classList.add('hidden');
    }
  });

  menuBtn.addEventListener('click', () => {
    sidebar.classList.toggle('hidden');
  });

//logic to highlight the clicked link
//  const navLinks = document.querySelectorAll('.nav-link');

// navLinks.forEach(link => {
//   link.addEventListener('click', () => {
//     // Remove active state from all links
//     navLinks.forEach(l => l.classList.remove('bg-teal-500', 'text-white'));

//     // Add active state to clicked link
//     link.classList.add('bg-teal-500', 'text-white');
//   });
// });

const links = document.querySelectorAll('.nav-link');
const sections = document.querySelectorAll('main section');

// Default: show Dashboard and highlight it
document.getElementById('dashboard').classList.remove('hidden');
links[0].classList.add('bg-teal-500','text-white');

links.forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    const target = link.getAttribute('data-section');

    // Hide all sections
    sections.forEach(sec => sec.classList.add('hidden'));

    // Show target section
    document.getElementById(target).classList.remove('hidden');

    // Active link styling
    links.forEach(l => l.classList.remove('bg-teal-500','text-white'));
    link.classList.add('bg-teal-500','text-white');
  });
});

document.addEventListener('DOMContentLoaded', () => {
  const addBtn = document.getElementById('addPackageBtn');
  const form = document.getElementById('addPackageForm');
  const cancelBtn = document.getElementById('cancelPackageBtn');

  if (addBtn && form && cancelBtn) {
    addBtn.addEventListener('click', () => {
      form.classList.remove('hidden');
      addBtn.classList.add('hidden');
    });

    cancelBtn.addEventListener('click', () => {
      form.classList.add('hidden');      // hide form
      addBtn.classList.remove('hidden');
      form.querySelector('form').reset(); // reset fields
    });
  }
});
