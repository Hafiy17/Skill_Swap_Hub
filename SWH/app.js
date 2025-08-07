document.addEventListener('DOMContentLoaded', function () {
    // Fetch skills from data.php on page load
    fetch('data2.php')
        .then(response => response.json())
        .then(skills => {
            displaySkills(skills);
        })
        .catch(error => {
            console.error("Error loading skills:", error);
        });

    // Function to display skills
    function displaySkills(skills) {
        const skillsGrid = document.getElementById('skills-grid');
        if (!skillsGrid) return;

        skillsGrid.innerHTML = '';

        skills.forEach(skill => {
            const skillCard = document.createElement('div');
            skillCard.className = 'skill-card';

            skillCard.innerHTML = `
                <div class="skill-card-header">
                    <h3>${skill.skillOffer}</h3>
                </div>
                <div class="skill-card-body">
                    <div class="skill-meta">
                        <span><i class="fas fa-user"></i> ${skill.name}</span>
                        <span><i class="fas fa-map-marker-alt"></i> ${skill.location}</span>
                    </div>
                    <div class="skill-meta">
                        <span><i class="fas fa-star"></i> ${skill.skillLevel}</span>
                        <span><i class="fas fa-clock"></i> ${skill.availability || 'Flexible'}</span>
                    </div>
                    <p class="skill-description">Email: <strong>${skill.email}</strong></p>
                    <p class="skill-description">Wants to learn: <strong>${skill.skillWant}</strong></p>
                    <a href="mailto:${skill.email}" class="skill-contact">Contact to Swap</a>
                </div>
            `;

            skillsGrid.appendChild(skillCard);
        });
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
});
