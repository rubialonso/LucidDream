const initSlider = () => {
    const imageList = document.querySelector(".slider-wrapper .image-list");
    const slideButtons = document.querySelectorAll(".slider-wrapper .slide-button");
    const sliderScrollbar = document.querySelector(".container .slider-scrollbar");
    const scrollbarThumb = sliderScrollbar.querySelector(".scrollbar-thumb");

    let maxScrollLeft = imageList.scrollWidth - imageList.clientWidth;

    // Actualizar medidas al cambiar el tamaño
    const updateSlider = () => {
        maxScrollLeft = imageList.scrollWidth - imageList.clientWidth;
        handleSlideButtons();
        updateScrollThumbPosition();
    };

    // Scrollbar
    scrollbarThumb.addEventListener("mousedown", (e) => {
        const startX = e.clientX;
        const thumbPosition = scrollbarThumb.offsetLeft;
        const maxThumbPosition =
            sliderScrollbar.getBoundingClientRect().width - scrollbarThumb.offsetWidth;

        const handleMouseMove = (e) => {
            const deltaX = e.clientX - startX;
            const newThumbPosition = thumbPosition + deltaX;

            const boundedPosition = Math.max(
                0,
                Math.min(maxThumbPosition, newThumbPosition)
            );

            const scrollPosition =
                (boundedPosition / maxThumbPosition) * maxScrollLeft;

            scrollbarThumb.style.left = `${boundedPosition}px`;
            imageList.scrollLeft = scrollPosition;
        };

        const handleMouseUp = () => {
            document.removeEventListener("mousemove", handleMouseMove);
            document.removeEventListener("mouseup", handleMouseUp);
        };

        document.addEventListener("mousemove", handleMouseMove);
        document.addEventListener("mouseup", handleMouseUp);
    });

    // Botones
    slideButtons.forEach(button => {
        button.addEventListener("click", () => {

            const direction = button.id === "prev-slide" ? -1 : 1;

            // 300px de imagen + 20px del gap
            const scrollAmount = 320 * direction;

            imageList.scrollBy({
                left: scrollAmount,
                behavior: "smooth"
            });

        });
    });

    const handleSlideButtons = () => {
        slideButtons[0].style.display =
            imageList.scrollLeft <= 0 ? "none" : "flex";

        slideButtons[1].style.display =
            imageList.scrollLeft >= maxScrollLeft - 5 ? "none" : "flex";
    };

    const updateScrollThumbPosition = () => {
        const thumbPosition =
            (imageList.scrollLeft / maxScrollLeft) *
            (sliderScrollbar.clientWidth - scrollbarThumb.offsetWidth);

        scrollbarThumb.style.left = `${thumbPosition}px`;
    };

    imageList.addEventListener("scroll", () => {
        updateScrollThumbPosition();
        handleSlideButtons();
    });

    window.addEventListener("resize", updateSlider);

    updateSlider();
};

window.addEventListener("load", initSlider);
