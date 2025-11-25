<!-- =============== Footer-section start ============ -->

<footer class="footer-section sibling-2">
    <div class="footer-top">
        <div class="container-xl container-lg-fluid container">
            <div class="row justify-content-center gy-5">
                <div class="col-lg-10">
                    <div class="footer-item q-links">
                        <ul class="link-list">
                            <li><a href="{{ route('web.index') }}">Home</a></li>
                            <li><a href="{{ route('web.about') }}">About</a></li>
                            <li><a href="{{ route('web.desti') }}">Destinations</a></li>
                            <li><a href="{{ route('web.gallery') }}">Gallery</a></li>
                            <li><a href="{{ route('web.tour-p') }}">Tour Packages</a></li>
                            <li><a href="{{ route('web.taxi') }}">Taxi Booking</a></li>
                            <li><a href="{{ route('web.tempo') }}">Tempo Traveller Booking</a></li>
                            <li><a href="{{ route('web.contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-8">
                    <div class="footer-item contact-item last-footer">
                        <h4>Connect With Us</h4>
                        <img src="{{ asset('assets/images/flogo.png') }}" alt="" class="flogo">
                        {{-- <h3 style="text-align: center; color: white;padding: 10px 0px 10px;font-size: 22px;">THE DIVINE
                            TRAVEL</h3> --}}
                        <ul class="contact-list">
                            <li>
                                <div class="icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div class="text">
                                    Rynjah Main Rd, R. R. Colony, Rynjah Shillong, Meghalaya - 793006
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="text">
                                    <a
                                        href="mailto:thedivinetravel01@gmail.com"><span>thedivinetravel01@gmail.com</span></a>
                                    <!-- <a
                                    href="https://demo.egenslab.com/cdn-cgi/l/email-protection#9be8eeebebf4e9efdbfee3faf6ebf7feb5f8f4f6"><span
                                        class="__cf_email__"
                                        data-cfemail="1e6d6b6e6e716c6a5e7b667f736e727b307d7173">[email&#160;protected]</span></a> -->
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div class="text dinl">
                                    <a href="tel:8787488801">+91 8787488801</a>&nbsp;/&nbsp;<a href="tel:6033422742">+91
                                        6033422742</a>
                                    <!-- <a href="tel:+8801761111457">+880 176 1111 457</a> -->
                                </div>
                            </li>
                        </ul>
                        <ul class="footer-social last-footer-social">
                            <li><a href="https://www.facebook.com/share/1LCNAmStpr/" target="_blank"><i
                                        class='bx bxl-facebook'></i></a>
                            </li>
                            <li><a href="https://www.instagram.com/the_divine_travel?igsh=b3BrajhvYmJ6eHd4"
                                    target="_blank"><i class='bx bxl-instagram'></i></a>
                            </li>
                            <li><a href="https://youtube.com/@the_divine_travel?si=_rMlLIFI-v7sUu1O" target="_blank"><i
                                        class='bx bxl-youtube'></i></a>
                            <li><a href="https://x.com/divinetravel01?t=4zU739IHASEyb5pwoIR-Fg&s=09" target="_blank"><i
                                        class='bx bxl-twitter'></i></a>
                            </li>
                            <li><a href="https://www.linkedin.com/in/pankaj-nama-b7aa61285/" target="_blank"><i
                                        class='bx bxl-linkedin'></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="footer-bottom">
            <div class="row d-flex align-items-center justify-content-center g-3">
                <div class="col-lg-12 text-lg-center text-center px-1">
                    <p class="text-center fpo">&copy; Copyright
                        <script>
                            document.write(new Date().getFullYear());
                        </script> - <span><strong>THE DIVINE TRAVEL</strong></span> - All rights Reserved
                    </p>
                    <p class="text-center spo">
                        All content, including text, images, and other materials, on this website is protected by
                        copyright law. Reproduction, distribution, or transmission of any content without prior written
                        permission from THE DIVINE TRAVEL is strictly prohibited. Unauthorized use may result in legal
                        action.
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- =============== Footer-section end =============== -->

<!-- js file link -->
<script data-cfasync="false" src="../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.nice-select.js') }}"></script>
<script src="{{ asset('assets/js/odometer.min.js') }}"></script>
<script src="{{ asset('assets/js/viewport.jquery.js') }}"></script>
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<!-- Lightbox JS -->
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox-plus-jquery.min.js"></script> --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the navigation element
        const nav = document.querySelector('.linkers');

        // Store the original position of the nav
        const navOriginalPosition = nav.getBoundingClientRect().top + window.scrollY;

        // The offset from the top where you want the nav to stick (e.g., 100px from top)
        const stickyOffset = 140;

        // Handle scroll event
        window.addEventListener('scroll', function() {
            // Current scroll position
            const scrollPosition = window.scrollY;

            // Check if we've scrolled past the point where we want the nav to stick
            if (scrollPosition > navOriginalPosition - stickyOffset) {
                // Make the nav fixed at the desired position
                nav.style.position = 'fixed';
                nav.style.top = stickyOffset + 'px';
                nav.style.width = nav.parentElement.offsetWidth + 'px'; // Maintain width
                nav.style.zIndex = '9';
            } else {
                // Return nav to its original position
                nav.style.position = 'static';
            }
        });
    });
</script>


<script>
    // Optional: Add throttling to improve scroll performance
    function throttle(fn, delay) {
        let lastCall = 0;
        return function(...args) {
            const now = new Date().getTime();
            if (now - lastCall < delay) return;
            lastCall = now;
            return fn(...args);
        }
    }

    // Use throttled version of the scroll handler
    window.addEventListener('scroll', throttle(function() {
        // Your scroll handling code here
    }, 50));
</script>



<script>
    let index = 0;
    const slides = document.querySelector(".two-slides");
    const dots = document.querySelectorAll(".dot");

    function showSlide(n) {
        index = n;
        slides.style.transform = `translateX(${-index * 100}%)`;
        dots.forEach(dot => dot.classList.remove("active"));
        dots[index].classList.add("active");
    }

    function nextSlide() {
        index = (index + 1) % dots.length;
        showSlide(index);
    }

    function goToSlide(n) {
        showSlide(n);
    }

    setInterval(nextSlide, 3000); // Auto-slide every 3 seconds
</script>


{{-- review js --}}

<script>
    const ratings = [{
            stars: "5",
            count: 550
        },
        {
            stars: "4",
            count: 135
        },
        {
            stars: "3",
            count: 11
        },
        {
            stars: "2",
            count: 2
        },
        {
            stars: "1",
            count: 2
        }
    ];
    const maxCount = Math.max(...ratings.map(r => r.count));

    const ratingContainer = document.getElementById("rating-bars");
    ratings.forEach(rating => {
        const barDiv = document.createElement("div");
        barDiv.classList.add("rating-bar");
        barDiv.innerHTML = `
                <span class="star-label">${rating.stars} <span class="r-star"><i class="bi bi-star-fill"></i></span></span>
                <div class="bar-container">
                    <div class="bar" style="width: ${(rating.count / maxCount) * 100}%;"></div>
                </div>
                <span class="count">${rating.count}+</span>
            `;
        ratingContainer.appendChild(barDiv);
    });
</script>

{{-- Safari Form --}}
{{-- 
<script>
    $(document).ready(function() {
        const $safariSelect = $('select[name="kaziranga-s"]');
        const $zoneSelect = $('select[name="kaziranga-szone"]');
        const $timeSelect = $('select[name="kaziranga-stime"]');

        // Cache all original options
        const allZoneOptions = $zoneSelect.find('option').clone();
        const allTimeOptions = $timeSelect.find('option').clone();

        $safariSelect.on('change', function() {
            const selectedId = $(this).find('option:selected').attr('id');

            // Reset and filter zone options
            $zoneSelect.html(allZoneOptions.clone());
            if (selectedId === 'kaz-elep') {
                $zoneSelect.find('.jeep-op').remove(); // remove jeep-only zones
            } else if (selectedId === 'kaz-jeep') {
                $zoneSelect.find('.elep-op').remove(); // remove elephant-only zones
            }

            // Reset and filter time options
            $timeSelect.html(allTimeOptions.clone());
            if (selectedId === 'kaz-elep') {
                $timeSelect.find('.jeep-t').remove(); // remove jeep times
            } else if (selectedId === 'kaz-jeep') {
                $timeSelect.find('.elep-t').remove(); // remove elephant times
            }

            // Re-initialize nice select after rebuilding options
            $zoneSelect.niceSelect('destroy').niceSelect();
            $timeSelect.niceSelect('destroy').niceSelect();
        });
    });
</script> --}}

{{-- Safari Form --}}

{{-- safari persons --}}
{{-- <script>
    $(document).ready(function() {
        const $input = $('.s-person');
        const $warning = $input.siblings('.warning-msg');

        // Disable copy-paste
        $input.on('paste drop', function(e) {
            e.preventDefault();
        });

        // Live input restriction
        $input.on('input', function() {
            const max = parseInt($(this).attr('max'), 10);
            const min = parseInt($(this).attr('min'), 10) || 0;
            let val = parseInt($(this).val(), 10);

            if (isNaN(val)) return;

            if (val > max) {
                $(this).val(max);
                $warning.fadeIn();
            } else {
                $warning.fadeOut();
            }

            if (val < min) {
                $(this).val(min);
            }
        });

        // Hide warning when user focuses out or corrects input
        $input.on('blur', function() {
            const val = parseInt($(this).val(), 10);
            const max = parseInt($(this).attr('max'), 10);
            if (val <= max) {
                $warning.fadeOut();
            }
        });
    });
</script> --}}
{{-- safari persons --}}


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const modal = document.getElementById("customMessageModal");
        const closeButton = document.getElementById("closeButton");

        closeButton.addEventListener("click", function() {
            modal.style.display = "none";
        });
    });
</script>


{{-- User Action NULL --}}
{{-- <script>
    // Disable right-click
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });

    // Disable text selection events
    document.addEventListener('selectstart', function(e) {
        e.preventDefault();
    });

    // Disable copy, cut, paste
    ['copy', 'cut', 'paste'].forEach(function(evt) {
        document.addEventListener(evt, function(e) {
            e.preventDefault();
        });
    });

    // Disable keyboard shortcuts (Ctrl+U, Ctrl+C, F12, etc.)
    document.addEventListener('keydown', function(e) {
        if (
            e.ctrlKey && ['u', 'c', 's', 'a'].includes(e.key.toLowerCase()) ||
            e.key === 'F12' ||
            (e.ctrlKey && e.shiftKey && ['i', 'j'].includes(e.key.toLowerCase()))
        ) {
            e.preventDefault();
        }
    });
</script> --}}
{{-- User Action NULL --}}

{{-- Lazy Loading --}}

<script>
document.addEventListener("DOMContentLoaded", function() {
  const imgs = document.querySelectorAll("img");

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const img = entry.target;

        // Load actual image
        if (img.dataset.src) {
          img.src = img.dataset.src;
        }

        img.onload = () => {
          img.classList.add("lazy-loaded"); // trigger fade-in
        };

        img.removeAttribute("data-src"); // cleanup
        observer.unobserve(img);
      }
    });
  }, { rootMargin: "100px" });

  imgs.forEach(img => {
    // Store original src into data-src
    if (!img.dataset.src && img.src) {
      img.dataset.src = img.src;
      img.removeAttribute("src"); 
    }
    observer.observe(img);
  });
});
</script>

{{-- Lazy Loading --}}

<!-- ✅ Place the fallback noscript block here -->
<noscript>
  <style>
    img { opacity: 1 !important; } /* Ensure images show normally */
  </style>
</noscript>

</body>



</html>
