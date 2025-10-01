<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<?php astra_content_bottom(); ?>
	</div> <!-- ast-container -->
	</div><!-- #content -->
<?php
	astra_content_after();

	astra_footer_before();

	astra_footer();

	astra_footer_after();
?>
	</div><!-- #page -->
<?php
	astra_body_bottom();
	wp_footer();
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Define the new SVG
    const newSvg = `
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.2031 10.3281L11.5781 15.9531C11.535 15.9961 11.4839 16.0303 11.4276 16.0536C11.3713 16.077 11.3109 16.089 11.25 16.089C11.1891 16.089 11.1287 16.077 11.0724 16.0536C11.0161 16.0303 10.965 15.9961 10.9219 15.9531C10.8788 15.91 10.8446 15.8588 10.8213 15.8025C10.798 15.7462 10.786 15.6859 10.786 15.6249C10.786 15.564 10.798 15.5036 10.8213 15.4473C10.8446 15.391 10.8788 15.3399 10.9219 15.2968L15.7422 10.4687H3.125C3.00068 10.4687 2.88145 10.4193 2.79354 10.3314C2.70564 10.2435 2.65625 10.1242 2.65625 9.99993C2.65625 9.87561 2.70564 9.75638 2.79354 9.66847C2.88145 9.58056 3.00068 9.53118 3.125 9.53118H15.7422L10.9219 4.70305C10.8349 4.61603 10.786 4.498 10.786 4.37493C10.786 4.25186 10.8349 4.13383 10.9219 4.0468C11.0089 3.95978 11.1269 3.91089 11.25 3.91089C11.3731 3.91089 11.4911 3.95978 11.5781 4.0468L17.2031 9.6718C17.2476 9.71412 17.2829 9.76503 17.3071 9.82143C17.3313 9.87784 17.3438 9.93856 17.3438 9.99993C17.3438 10.0613 17.3313 10.122 17.3071 10.1784C17.2829 10.2348 17.2476 10.2857 17.2031 10.3281Z" fill="currentColor"></path>
        </svg>`;

    // Select the elements
    const nextButton = document.querySelector(".elementor-swiper-button-next");
    const prevButton = document.querySelector(".elementor-swiper-button-prev");

    // Replace the SVG inside each button
    if (nextButton) {
        nextButton.innerHTML = newSvg;
    }
    if (prevButton) {
        prevButton.innerHTML = newSvg;
    }
});
    async function fetchTikTokData(videoUrl) {
        const apiUrl = `https://www.tiktok.com/oembed?url=${encodeURIComponent(videoUrl)}`;

        try {
            let response = await fetch(apiUrl);
            let data = await response.json();

            if (data.thumbnail_url) {
                let li = document.createElement("li");
                li.className = "splide__slide";
                li.innerHTML = `
                    <div class="video-container" data-video="${videoUrl}">
                        <img src="${data.thumbnail_url}" class="tiktok-cover" alt="TikTok Video Cover">
                    </div>
                `;
                document.getElementById("tiktok-videos").appendChild(li);
            }
        } catch (error) {
            console.error("Error fetching TikTok data:", error);
        }
    }

    // TikTok video URLs (Replace with actual video links)
    let videoLinks = [
        "https://www.tiktok.com/@rltembo/video/7481051344078425349",
		"https://www.tiktok.com/@rltembo/video/7203340395265199365",
		"https://www.tiktok.com/@rltembo/video/7210328281722227974",
		"https://www.tiktok.com/@rltembo/video/6997458589111635202",
    ];

    // Fetch TikTok data and display cover images
    Promise.all(videoLinks.map(video => fetchTikTokData(video))).then(() => {
        let splide = new Splide('#tiktok-slider', {
            type: 'loop',
            perPage: 3,  // Middle slide is the focus
            focus: 'center', // Keep middle slide in focus
            autoplay: false,
            speed: 500, 
            heightRatio: 0.56,
            gap: '10px',
        }).mount();

        // Function to play video on the middle slide
        function playMiddleVideo() {
            let slides = document.querySelectorAll('.video-container');

            slides.forEach((container, index) => {
                let videoUrl = container.getAttribute('data-video');
				let parentElement = container.parentElement;

				if (parentElement.classList.contains("is-active")) {
					container.innerHTML = `
                            <iframe src="https://www.tiktok.com/embed/${videoUrl.split('/').pop()}" 
                                width="100%" height="100%" frameborder="0" allowfullscreen></iframe>
                        `;
				} else {
                    container.innerHTML = `<img src="${videoLinks[index].thumbnail_url}" class="tiktok-cover">`;
				}
            });
        }

        // Play video on the middle slide at start
        splide.on('mounted', playMiddleVideo);

        // Play video on middle slide when slider moves
        splide.on('moved', playMiddleVideo);
    });

</script>
	</body>
</html>