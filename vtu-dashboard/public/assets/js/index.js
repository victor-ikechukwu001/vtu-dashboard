const container = document.getElementById('testimonialCarousel');

  function autoScroll() {
    const scrollStep = container.querySelector('.card').offsetWidth + 16; // card width + margin
    const maxScroll = container.scrollWidth - container.clientWidth;

    if (container.scrollLeft >= maxScroll) {
      container.scrollLeft = 0;
    } else {
      container.scrollBy({ left: scrollStep, behavior: 'smooth' });
    }
  }

  setInterval(autoScroll, 3000); // scrolls every 3 seconds

  
  window.addEventListener("load", () => {
    const loader = document.getElementById("loader-wrapper");
    loader.style.opacity = 0;
    setTimeout(() => {
      loader.style.display = "none";
    }, 500); // Adjust delay as needed
  });

