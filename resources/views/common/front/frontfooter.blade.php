<!-- Footer -->
<div id="footer">
    <div class="utf-footer-section-item-block">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-12">
                    <div class="utf-footer-item-links" style="text-align: center;">
                        <a href="{{ route('front.index') }}">
                            <img class="footer-logo" src="{{ asset('assets/Front/images/logo.png') }}" alt=""></a>
                    </div>
                </div>

                @php
                    $sectors = App\Models\SectorMaster::orderBy('strSectorName', 'asc')
                        ->take(5)
                        ->where([
                            'iStatus' => 1,
                            'isDelete' => 0,
                        ])
                        ->get();
                @endphp

                <div class="col-xl-3 col-md-3 col-sm-12">
                    <div class="utf-footer-item-links">
                        <h3>Job Sector</h3>
                        <ul>

                            @foreach ($sectors as $sector)
                                <li>
                                    <a title="{{ $sector->strSectorName }}"
                                        href="{{ route('front.sector_detail', $sector->strSlug) }}">
                                        <i class="icon-feather-chevron-right"></i>
                                        <span>
                                            {{ \Illuminate\Support\Str::words(strip_tags($sector->strSectorName), 2, '...') }}
                                        </span></a>
                                </li>
                            @endforeach

                        </ul>
                    </div>
                </div>


                <div class="col-xl-2 col-md-3 col-sm-12">
                    <div class="utf-footer-item-links">
                        <h3>Quick Links</h3>
                        <ul>
                            <li>
                                <a href="{{ route('front.index') }}"><i class="icon-feather-chevron-right"></i>
                                    <span>Home</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('front.about') }}"><i class="icon-feather-chevron-right"></i>
                                    <span>About
                                        Us</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('front.contact') }}"><i class="icon-feather-chevron-right"></i>
                                    <span>Contact
                                        Us</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('front.service_list') }}">
                                    <i class="icon-feather-chevron-right"></i>
                                    <span>Service</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('front.career') }}">
                                    <i class="icon-feather-chevron-right"></i>
                                    <span>Career/Job</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-4 col-md-4 col-sm-12">
                    <div class="utf-footer-item-links">
                        <h3>Contact Info </h3>
                        <ul>
                            <li>
                                <a href="tel:+91 9898283435"><i class="icon-feather-phone"></i> <span>
                                        +91 9898283435</span></a>
                            </li>
                            <li><a href="mailto:info@talentverve.com"><i class="icon-feather-mail"></i>
                                    <span>info@talentverve.com</span></a>
                            </li>
                            <li><a href="https://www.google.com/maps/place/Sharnam+County,+66,+SOBO+Centre+Rd,+South+Bopal,
                            +Bopal,+Ahmedabad,+Gujarat+380057/@23.016439,72.4492297,14z/data=!3m1!4b1!4m6!3m5!1s0x395e9ba62a01cbbd
                            :0x99223b43d2dabfe0!8m2!3d23.0164407!4d72.4698294!16s%2Fg%2F11y5j6yvxm?entry=ttu&g_ep=EgoyMDI1MDkxNy4wIKXMDSoASAFQAw%3D%3D" target="_blank"
                            style="display: flex;align-items: flex-start;gap: 8px;"><i
                                        class="icon-feather-map-pin"></i> <span>Talent Verve HR Consulting.112,
                                        Sharnam County, South
                                        Bopal, Ahemedabad 380058 </span></a></li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Copyrights -->
    <div class="utf-footer-copyright-item">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-md-6 col-sm-12">
                    <p style="color: #fff;">Copyright &copy; 2025 All Rights Reserved.</p>
                </div>
                <div class="col-xl-6 col-md-6 col-sm-12">
              <div class="footer-social-links">
                <ul>
                  <li><a href="https://x.com/Talentvervehr" target="_blank"><i class="icon-brand-twitter"></i></a></li>
                  <!-- <li><a href="#"><i class="icon-brand-facebook"></i></a></li> -->
                  <li><a href="https://www.instagram.com/talentvervehr/" target="_blank"><i class="icon-brand-instagram"></i></a></li>
                  <li><a href="https://www.linkedin.com/company/talentverve-hr-consulting/" target="_blank"><i class="icon-brand-linkedin"></i></a></li>
                </ul>
              </div>
            </div>
            </div>
        </div>
    </div>
    <!-- Footer Copyrights / End -->
</div>
<!-- Footer / End -->
