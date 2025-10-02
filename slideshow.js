<script>
    const images = [
        "image/red_shoes1.png",
        "image/red_shoes2.png",
        "image/red_shoes3.png",
        "image/red_shoes4.png"
    ];

    let currentIndex = 0;
    const imageBox = document.getElementById("imagebox");

    function showSlide(index) {
        currentIndex = index;
        if (currentIndex < 0) {
            currentIndex = images.length - 1;
        } else if (currentIndex >= images.length) {
            currentIndex = 0;
        }
        imageBox.src = images[currentIndex];
    }

    function nextSlide() {
        showSlide(currentIndex + 1);
    }

    // Automatically advance the slideshow every 3 seconds
    setInterval(nextSlide, 3000);

    // Existing onclick functions remain, but we update them
    function functio(small) {
        let index = images.indexOf(small.src);
        if (index !== -1) {
            showSlide(index);
        }
    }

    //Initialize the first image.
    showSlide(0);

</script>