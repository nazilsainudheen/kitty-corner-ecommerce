// JavaScript for Slideshow functionality
let slideIndex = 0;

function showSlides() {
    let slides = document.getElementsByClassName("slide");
    
    // Hide all slides
    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    
    // Show the next slide
    slideIndex++;
    
    // If we've reached the end, loop back to the first slide
    if (slideIndex > slides.length) {
        slideIndex = 1;
    }
    
    // Display the current slide
    slides[slideIndex - 1].style.display = "block";
    
    // Call this function every 3 seconds
    setTimeout(showSlides, 3000);
}

// Start the slideshow when the page loads
window.onload = showSlides;
