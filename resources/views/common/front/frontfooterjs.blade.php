<!-- Scripts -->
<script src="{{ asset('assets/Front/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/jquery-migrate-3.0.0.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/mmenu.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/tippy.all.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/bootstrap-slider.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/snackbar.js') }}"></script>
<script src="{{ asset('assets/Front/js/clipboard.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/counterup.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/slick.min.js') }}"></script>
<script>
        $(document).ready(function() {
            $('.utf-blog-carousel-block').slick({
                slidesToShow: 2, // 2 blogs at a time on large screen
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                dots: false,
                arrows: false,
                responsive: [{
                    breakpoint: 992, // below 992px show 1 blog
                    settings: {
                        slidesToShow: 1
                    }
                }]
            });
        });
    </script>
<script src="{{ asset('assets/Front/js/custom_jquery.js') }}"></script>
<script src="{{ asset('assets/Front/js/typed.js') }}"></script>



<script src="https://maps.googleapis.com/maps/api/js?key=&amp;libraries=places"></script>
<script src="{{ asset('assets/Front/js/infobox.min.js') }}"></script>
<script src="{{ asset('assets/Front/js/markerclusterer.js') }}"></script>
<script src="{{ asset('assets/Front/js/maps.js') }}"></script>
