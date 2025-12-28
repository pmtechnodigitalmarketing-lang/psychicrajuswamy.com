<section class="about-grid-section">
    <div class="grid-container">
        
        <!-- First Service Box -->
        <div class="grid-item fade-in-zoom">
            <h2 class="grid-title">About Psychic Raju Swamy</h2>
            <p class="grid-description">
                Psychic Raju Swamy offers expert astrology guidance, helping clients from New York and beyond. Known for his insight and accuracy, his counsel has changed lives by providing clarity and confidence in making important life decisions.
            </p>
            <button onclick="location.href='contact-us.php'" class="grid-btn">Book Appointment</button>
        </div>

        <!-- Second Service Box -->
        <div class="grid-item fade-in-zoom">
            <h2 class="grid-title">48-Hour Luck Transformation</h2>
            <p class="grid-description">
                If bad luck or negative energy surrounds you, Psychic Raju Swamy offers 48-hour negative energy removal, restoring balance and positivity. His techniques cleanse and renew, providing a path forward free of obstacles.
            </p>
        </div>

        <!-- Third Service Box -->
        <div class="grid-item fade-in-zoom">
            <h2 class="grid-title">Reconnect in 9 Days</h2>
            <p class="grid-description">
                Need to reconnect with a loved one? Psychic Raju Swamy offers personalized approaches to help mend and restore relationships within a short timeframe. Rekindle connections and bring warmth back into your life.
            </p>
        </div>

        <!-- Fourth Service Box -->
        <div class="grid-item fade-in-zoom">
            <h2 class="grid-title">Win Hearts Through Growth</h2>
            <p class="grid-description">
                No begging needed! Psychic Raju Swamy believes in empowering you to grow, which naturally attracts positive relationships. Build self-worth and connect with those around you authentically.
            </p>
        </div>

        <!-- Fifth Service Box -->
        <div class="grid-item fade-in-zoom">
            <h2 class="grid-title">Balance Through Astrology</h2>
            <p class="grid-description">
                Psychic Raju Swamy’s astrological insights provide clients with peace of mind and clarity. Whether you’re facing career challenges or personal dilemmas, his guidance offers practical, intuitive support.
            </p>
        </div>

        <!-- Sixth Service Box -->
        <div class="grid-item fade-in-zoom">
            <h2 class="grid-title">Guided Meditation for Strength</h2>
            <p class="grid-description">
                Overcome obstacles with Psychic Raju Swamy’s guided meditation. His sessions enhance focus, reduce stress, and help cultivate resilience and strength to face life’s challenges head-on.
            </p>
        </div>

    </div>
</section>
<style>
	/* Section and Container Styling */
.about-grid-section {
    padding: 60px 20px;
    background: linear-gradient(135deg, #ff885b, #ff6000);
    color: #fff;
}

.grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    max-width: 1200px;
    margin: auto;
}

/* Grid Item Styling */
.grid-item {
    background: rgba(255, 255, 255, 0.1);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
    transform: scale(0.95);
    transition: transform 0.5s ease, opacity 0.5s ease;
    opacity: 0;
}

.grid-title {
    font-size: 1.8em;
    color: #ffdfb3;
    margin-bottom: 10px;
    animation: colorPulse 4s infinite alternate;
}

.grid-description {
    font-size: 1.3em;
    line-height: 1.6;
    color: #fff;
}

.grid-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    background-color: #ff4700;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    transition: transform 0.3s ease;
}

.grid-btn:hover {
    transform: scale(1.05);
}

/* Scroll Reveal Animation */
.fade-in-zoom {
    transform: scale(0.9);
}

.visible {
    opacity: 1;
    transform: scale(1);
}

/* Color Animation for Titles */
@keyframes colorPulse {
    0% { color: #ffdfb3; }
    100% { color: #fff; }
}

</style>
<script>
	document.addEventListener('scroll', () => {
    const elements = document.querySelectorAll('.grid-item');
    elements.forEach(element => {
        const position = element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        
        if (position < windowHeight - 50) {
            element.classList.add('visible');
        }
    });
});

</script>